<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportingTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_submit_a_lost_item_report_and_untrusted_fields_are_ignored(): void
    {
        Storage::fake('public');
        $student = User::factory()->create(['role' => 'student']);
        $otherStudent = User::factory()->create(['role' => 'student']);
        $admin = User::factory()->create(['role' => 'admin']);
        $photo = UploadedFile::fake()->image('unsafe name.jpg');

        $response = $this->actingAs($student)->post(route('siswa.laporan.store'), $this->validPayload([
            'jenis_laporan' => 'hilang',
            'foto' => $photo,
            'status' => 'published',
            'admin_id' => $admin->id,
            'user_id' => $otherStudent->id,
        ]));

        $report = Laporan::with('barang')->firstOrFail();

        $response->assertRedirect(route('siswa.laporan.index'))
            ->assertSessionHas('success')
            ->assertSessionHas('created_laporan_id', $report->id);
        $this->assertSame('hilang', $report->jenis_laporan);
        $this->assertSame('pending', $report->status);
        $this->assertSame($student->id, $report->user_id);
        $this->assertNull($report->admin_id);
        $this->assertSame('Tas Sekolah', $report->barang->nama_barang);
        $this->assertStringStartsWith('reports/', $report->foto);
        $this->assertStringNotContainsString('unsafe name', $report->foto);
        Storage::disk('public')->assertExists($report->foto);
    }

    public function test_student_can_submit_a_found_item_report(): void
    {
        Storage::fake('public');
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)->post(route('siswa.laporan.store'), $this->validPayload([
            'jenis_laporan' => 'ditemukan',
            'foto' => UploadedFile::fake()->image('found.webp')->mimeType('image/webp'),
        ]))->assertRedirect(route('siswa.laporan.index'));

        $this->assertDatabaseHas('laporans', [
            'user_id' => $student->id,
            'jenis_laporan' => 'ditemukan',
            'status' => 'pending',
            'admin_id' => null,
        ]);
    }

    public function test_report_requires_valid_photo_type_and_a_maximum_size_of_two_megabytes(): void
    {
        Storage::fake('public');
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($student)->from(route('siswa.laporan.create'))
            ->post(route('siswa.laporan.store'), $this->validPayload([
                'foto' => UploadedFile::fake()->create('payload.jpg', 10, 'text/plain'),
            ]))
            ->assertRedirect(route('siswa.laporan.create'))
            ->assertSessionHasErrors('foto');

        $this->from(route('siswa.laporan.create'))
            ->post(route('siswa.laporan.store'), $this->validPayload([
                'foto' => UploadedFile::fake()->image('too-large.jpg')->size(2049),
            ]))
            ->assertRedirect(route('siswa.laporan.create'))
            ->assertSessionHasErrors('foto');

        $this->assertDatabaseCount('laporans', 0);
        $this->assertDatabaseCount('barangs', 0);
    }

    public function test_student_report_history_only_contains_the_authenticated_students_reports(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $otherStudent = User::factory()->create(['role' => 'student']);
        $mine = $this->createReport($student, 'Milik Saya');
        $theirs = $this->createReport($otherStudent, 'Milik Siswa Lain');

        $this->actingAs($student)->get(route('siswa.laporan.index'))
            ->assertOk()
            ->assertSee('Milik Saya')
            ->assertDontSee('Milik Siswa Lain')
            ->assertSee(route('siswa.barang.show', $mine), false)
            ->assertDontSee(route('siswa.barang.show', $theirs), false);
    }

    public function test_pending_reports_are_hidden_from_catalog_and_other_students(): void
    {
        $owner = User::factory()->create(['role' => 'student']);
        $viewer = User::factory()->create(['role' => 'student']);
        $pending = $this->createReport($owner, 'Belum Dipublikasi');

        $this->actingAs($viewer)->get(route('siswa.barang.index'))
            ->assertOk()
            ->assertDontSee('Belum Dipublikasi');
        $this->get(route('siswa.barang.show', $pending))->assertNotFound();

        $this->actingAs($owner)->get(route('siswa.barang.show', $pending))
            ->assertOk()
            ->assertSee('Belum Dipublikasi');
    }

    public function test_admin_can_publish_or_reject_pending_reports_and_is_recorded_as_verifier(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $report = $this->createReport(User::factory()->create(), 'Disetujui');

        $this->actingAs($admin)->get(route('admin.laporan.pending'))
            ->assertRedirect(route('admin.laporan.index', ['status' => 'pending']));

        $this->get(route('admin.laporan.index', ['status' => 'pending']))
            ->assertOk()
            ->assertSee('Disetujui')
            ->assertSee('Semua laporan siswa');

        $this->post(route('admin.laporan.verifikasi', $report), [
            'status' => 'published',
        ])->assertRedirect();

        $report->refresh();
        $this->assertSame('published', $report->status);
        $this->assertSame($admin->id, $report->admin_id);
        $this->assertDatabaseHas('laporans', ['id' => $report->id, 'status' => 'published']);

        $rejectedReport = $this->createReport(User::factory()->create(), 'Ditolak');
        $this->post(route('admin.laporan.verifikasi', $rejectedReport), [
            'status' => 'rejected',
            'catatan_admin' => 'Mohon unggah foto yang lebih jelas.',
        ])->assertRedirect();

        $this->assertDatabaseHas('laporans', [
            'id' => $rejectedReport->id,
            'status' => 'rejected',
            'admin_id' => $admin->id,
            'catatan_admin' => 'Mohon unggah foto yang lebih jelas.',
        ]);
    }

    public function test_student_cannot_publish_reports_and_admin_must_supply_rejection_note(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $report = $this->createReport(User::factory()->create(), 'Laporan Tertunda');

        $this->actingAs($student)->post(route('admin.laporan.verifikasi', $report), [
            'status' => 'published',
        ])->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->post(route('admin.laporan.verifikasi', $report), [
            'status' => 'rejected',
        ])->assertSessionHasErrors('catatan_admin');

        $this->assertDatabaseHas('laporans', ['id' => $report->id, 'status' => 'pending']);
    }

    public function test_approved_reports_appear_in_catalog_after_publication(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $report = $this->createReport(User::factory()->create(), 'Sekarang Aktif');
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($admin)->post(route('admin.laporan.verifikasi', $report), [
            'status' => 'published',
        ])->assertRedirect();

        $this->actingAs($student)->get(route('siswa.barang.index'))
            ->assertOk()
            ->assertSee('Sekarang Aktif');
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'jenis_laporan' => 'hilang',
            'nama_barang' => 'Tas Sekolah',
            'kategori' => 'Perlengkapan sekolah',
            'merk' => 'Contoh',
            'deskripsi' => 'Tas berwarna biru dengan gantungan kecil.',
            'lokasi' => 'Ruang kelas XII RPL',
            'tanggal_kejadian' => now()->subDay()->toDateString(),
            'foto' => UploadedFile::fake()->image('barang.jpg'),
        ], $overrides);
    }

    private function createReport(User $owner, string $name): Laporan
    {
        $barang = Barang::create([
            'nama_barang' => $name,
            'kategori' => 'Perlengkapan sekolah',
            'deskripsi' => 'Data laporan untuk pengujian.',
        ]);

        return Laporan::create([
            'barang_id' => $barang->id,
            'user_id' => $owner->id,
            'jenis_laporan' => 'hilang',
            'lokasi' => 'Ruang kelas',
            'tanggal_kejadian' => now()->subDay()->toDateString(),
            'tanggal_laporan' => now()->toDateString(),
            'status' => 'pending',
        ]);
    }
}
