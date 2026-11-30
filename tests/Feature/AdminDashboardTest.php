<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\Klaim;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_statistics_are_calculated_from_database(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'student']);

        $this->createReport($student, 'pending', 'hilang');
        $publishedFound = $this->createReport($student, 'published', 'ditemukan');
        $this->createReport($student, 'completed', 'ditemukan');
        $this->createClaim($publishedFound, $student, 'pending');
        $this->createClaim($publishedFound, $student, 'approved');

        $this->actingAs($admin)->get(route('dashboard.admin'))
            ->assertOk()
            ->assertSee('Total barang')
            ->assertSee('Total laporan')
            ->assertSee('Menunggu verifikasi')
            ->assertSee('Total klaim')
            ->assertSee('Klaim tertunda')
            ->assertSee('Barang ditemukan')
            ->assertSee('Barang selesai');
    }

    public function test_admin_can_open_each_admin_menu_and_student_is_forbidden(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'student']);
        $report = $this->createReport($student, 'pending', 'ditemukan');
        $claim = $this->createClaim($report, User::factory()->create(['role' => 'student']));
        ActivityLog::create([
            'user_id' => $admin->id,
            'aktivitas' => 'test_activity',
            'deskripsi' => 'Aktivitas uji.',
        ]);

        $this->actingAs($admin)->get(route('dashboard.admin'))->assertOk();
        $this->get(route('admin.barang.index'))->assertOk();
        $this->get(route('admin.barang.show', $report->barang))->assertOk();
        $this->get(route('admin.barang.edit', $report->barang))->assertOk();
        $this->get(route('admin.laporan.index'))->assertOk();
        $this->get(route('admin.laporan.show', $report))->assertOk();
        $this->get(route('admin.laporan.pending'))->assertRedirect(route('admin.laporan.index', ['status' => 'pending']));
        $this->get(route('admin.klaim.index'))->assertOk();
        $this->get(route('admin.klaim.show', $claim))->assertOk();
        $this->get(route('admin.klaim.pending'))->assertRedirect(route('admin.klaim.index', ['status' => 'pending']));
        $this->get(route('admin.activity.index'))->assertOk()->assertSee('Aktivitas uji.');

        $this->actingAs($student)->get(route('dashboard.admin'))->assertForbidden();
        $this->get(route('admin.barang.index'))->assertForbidden();
        $this->get(route('admin.laporan.index'))->assertForbidden();
        $this->get(route('admin.klaim.index'))->assertForbidden();
        $this->get(route('admin.activity.index'))->assertForbidden();
    }

    public function test_admin_can_edit_barang_but_cannot_delete_barang_with_report_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'student']);
        $report = $this->createReport($student, 'published', 'hilang');

        $this->actingAs($admin)->put(route('admin.barang.update', $report->barang), [
            'nama_barang' => 'Tas Revisi',
            'kategori' => 'Perlengkapan sekolah',
            'merk' => 'Merk Uji',
            'deskripsi' => 'Deskripsi diperbarui admin.',
        ])->assertRedirect(route('admin.barang.show', $report->barang));

        $this->assertDatabaseHas('barangs', [
            'id' => $report->barang_id,
            'nama_barang' => 'Tas Revisi',
            'merk' => 'Merk Uji',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'aktivitas' => 'barang_diperbarui',
        ]);

        $this->delete(route('admin.barang.destroy', $report->barang))
            ->assertStatus(409);
        $this->assertDatabaseHas('barangs', ['id' => $report->barang_id]);
    }

    public function test_admin_can_delete_unused_barang_and_audit_the_action(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $barang = Barang::create([
            'nama_barang' => 'Barang Tanpa Laporan',
            'kategori' => 'Aksesori',
            'deskripsi' => 'Belum pernah digunakan.',
        ]);

        $this->actingAs($admin)->delete(route('admin.barang.destroy', $barang))
            ->assertRedirect(route('admin.barang.index'));

        $this->assertDatabaseMissing('barangs', ['id' => $barang->id]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'aktivitas' => 'barang_dihapus',
        ]);
    }

    public function test_admin_search_and_status_filters_return_database_records(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'student', 'nama' => 'Siswa Contoh']);
        $pending = $this->createReport($student, 'pending', 'hilang');
        $published = $this->createReport($student, 'published', 'ditemukan');

        $this->actingAs($admin)->get(route('admin.laporan.index', [
            'q' => $pending->barang->nama_barang,
            'jenis' => 'hilang',
            'status' => 'pending',
        ]))->assertOk()
            ->assertSee($pending->barang->nama_barang)
            ->assertSee('Siswa Contoh')
            ->assertDontSee($published->barang->nama_barang);

        $this->get(route('admin.barang.index', ['q' => $pending->barang->nama_barang]))
            ->assertOk()->assertSee($pending->barang->nama_barang)->assertDontSee($published->barang->nama_barang);
    }

    public function test_report_and_claim_reviews_create_activity_records(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'student']);
        $report = $this->createReport($student, 'pending', 'hilang');
        $claimReport = $this->createReport($student, 'published', 'ditemukan');
        $claim = $this->createClaim($claimReport, User::factory()->create(['role' => 'student']));

        $this->actingAs($admin)->post(route('admin.laporan.verifikasi', $report), [
            'status' => 'published',
        ])->assertRedirect();
        $this->post(route('admin.klaim.verifikasi', $claim), [
            'status_klaim' => 'rejected',
            'catatan_admin' => 'Bukti kepemilikan belum cukup.',
        ])->assertRedirect();

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'aktivitas' => 'laporan_dipublikasikan',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'aktivitas' => 'klaim_ditolak',
        ]);
    }

    private function createReport(User $owner, string $status, string $type): Laporan
    {
        $barang = Barang::create([
            'nama_barang' => 'Barang Dashboard '.uniqid(),
            'kategori' => 'Perlengkapan sekolah',
            'deskripsi' => 'Barang uji untuk dashboard admin.',
        ]);

        return Laporan::create([
            'barang_id' => $barang->id,
            'user_id' => $owner->id,
            'jenis_laporan' => $type,
            'lokasi' => 'Ruang guru',
            'tanggal_kejadian' => now()->subDay()->toDateString(),
            'tanggal_laporan' => now()->toDateString(),
            'status' => $status,
        ]);
    }

    private function createClaim(Laporan $report, User $claimant, string $status = 'pending'): Klaim
    {
        return Klaim::create([
            'laporan_id' => $report->id,
            'user_id' => $claimant->id,
            'tanggal_klaim' => now()->toDateString(),
            'status_klaim' => $status,
            'keterangan' => 'Saya mengenali tanda khusus barang saya.',
        ]);
    }
}
