<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Klaim;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ClaimWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_claim_published_found_report_but_cannot_claim_own_report(): void
    {
        $owner = User::factory()->create(['role' => 'student']);
        $claimant = User::factory()->create(['role' => 'student']);
        $report = $this->createReport($owner, 'published', 'ditemukan');

        $this->actingAs($claimant)->post(route('siswa.klaim.store', $report), [
            'keterangan' => 'Ada tanda gores kecil di sisi kanan barang milik saya.',
            'status_klaim' => 'approved',
            'admin_id' => User::factory()->create(['role' => 'admin'])->id,
        ])->assertRedirect(route('siswa.klaim.index'))->assertSessionHas('success');

        $this->assertDatabaseHas('klaims', [
            'laporan_id' => $report->id,
            'user_id' => $claimant->id,
            'status_klaim' => 'pending',
            'admin_id' => null,
        ]);

        $this->post(route('siswa.klaim.store', $report), [
            'keterangan' => 'Klaim kedua yang masih pending untuk laporan sama.',
        ])->assertSessionHasErrors('keterangan');

        $this->actingAs($owner)->post(route('siswa.klaim.store', $report), [
            'keterangan' => 'Pemilik laporan tidak boleh mengklaim barangnya sendiri.',
        ])->assertForbidden();

        $this->assertDatabaseCount('klaims', 1);
    }

    public function test_claims_are_refused_for_unpublished_lost_or_completed_reports(): void
    {
        $owner = User::factory()->create(['role' => 'student']);
        $claimant = User::factory()->create(['role' => 'student']);
        $pending = $this->createReport($owner, 'pending', 'ditemukan');
        $lost = $this->createReport($owner, 'published', 'hilang');
        $completed = $this->createReport($owner, 'completed', 'ditemukan');

        $this->actingAs($claimant)->post(route('siswa.klaim.store', $pending), [
            'keterangan' => 'Bukti kepemilikan untuk laporan tertunda.',
        ])->assertForbidden();
        $this->post(route('siswa.klaim.store', $lost), [
            'keterangan' => 'Bukti kepemilikan untuk laporan barang hilang.',
        ])->assertForbidden();
        $this->post(route('siswa.klaim.store', $completed), [
            'keterangan' => 'Bukti kepemilikan untuk postingan selesai.',
        ])->assertForbidden();

        $this->assertDatabaseCount('klaims', 0);
    }

    public function test_admin_can_approve_claim_and_both_parties_receive_notifications(): void
    {
        Notification::fake();
        $owner = User::factory()->create(['role' => 'student']);
        $claimant = User::factory()->create(['role' => 'student']);
        $admin = User::factory()->create(['role' => 'admin']);
        $report = $this->createReport($owner, 'published', 'ditemukan');
        $claim = $this->createClaim($report, $claimant);

        $this->actingAs($admin)->get(route('admin.klaim.pending'))
            ->assertRedirect(route('admin.klaim.index', ['status' => 'pending']));

        $this->get(route('admin.klaim.index', ['status' => 'pending']))
            ->assertOk()->assertSee($report->barang->nama_barang)->assertSee($claimant->nama);

        $this->post(route('admin.klaim.verifikasi', $claim), [
            'status_klaim' => 'approved',
            'catatan_admin' => 'Pastikan detail barang cocok saat penyerahan.',
        ])->assertRedirect()->assertSessionHas('success');

        $claim->refresh();
        $this->assertSame('approved', $claim->status_klaim);
        $this->assertSame($admin->id, $claim->admin_id);
        $this->assertSame('Pastikan detail barang cocok saat penyerahan.', $claim->catatan_admin);
        $this->assertNull($claim->pelapor_confirmed_at);
        $this->assertNull($claim->pengaju_confirmed_at);

        Notification::assertSentTo($claimant, \App\Notifications\KlaimStatusNotification::class);
        Notification::assertSentTo($owner, \App\Notifications\KlaimStatusNotification::class);
    }

    public function test_admin_rejects_claim_with_note_and_only_claimant_is_notified(): void
    {
        Notification::fake();
        $owner = User::factory()->create(['role' => 'student']);
        $claimant = User::factory()->create(['role' => 'student']);
        $admin = User::factory()->create(['role' => 'admin']);
        $claim = $this->createClaim($this->createReport($owner, 'published', 'ditemukan'), $claimant);

        $this->actingAs($admin)->post(route('admin.klaim.verifikasi', $claim), [
            'status_klaim' => 'rejected',
        ])->assertSessionHasErrors('catatan_admin');

        $this->post(route('admin.klaim.verifikasi', $claim), [
            'status_klaim' => 'rejected',
            'catatan_admin' => 'Bukti yang diberikan belum cukup untuk memastikan kepemilikan.',
        ])->assertRedirect();

        $this->assertDatabaseHas('klaims', [
            'id' => $claim->id,
            'status_klaim' => 'rejected',
            'admin_id' => $admin->id,
            'catatan_admin' => 'Bukti yang diberikan belum cukup untuk memastikan kepemilikan.',
        ]);
        Notification::assertSentTo($claimant, \App\Notifications\KlaimStatusNotification::class);
        Notification::assertNotSentTo($owner, \App\Notifications\KlaimStatusNotification::class);
    }

    public function test_students_cannot_review_claims_and_only_claim_parties_can_see_history(): void
    {
        $owner = User::factory()->create(['role' => 'student', 'nama' => 'Owner Claim Test']);
        $claimant = User::factory()->create(['role' => 'student', 'nama' => 'Claimant Claim Test']);
        $outsider = User::factory()->create(['role' => 'student', 'nama' => 'Outsider Claim Test']);
        $claim = $this->createClaim($this->createReport($owner, 'published', 'ditemukan'), $claimant);

        $this->assertDatabaseHas('klaims', [
            'id' => $claim->id,
            'user_id' => $claimant->id,
            'laporan_id' => $claim->laporan_id,
        ]);
        $this->assertDatabaseHas('laporans', ['id' => $claim->laporan_id, 'user_id' => $owner->id]);
        $this->assertSame(1, Klaim::query()
            ->where('user_id', $owner->id)
            ->orWhereIn('laporan_id', Laporan::query()->where('user_id', $owner->id)->select('id'))
            ->count());

        $this->actingAs($owner)->get(route('siswa.klaim.index'))
            ->assertOk()->assertSee('Owner Claim Test')->assertSee('Bukti dan ciri khusus')->assertSee('Claimant Claim Test');

        $this->actingAs($claimant)->post(route('admin.klaim.verifikasi', $claim), [
            'status_klaim' => 'approved',
        ])->assertForbidden();

        $this->actingAs($outsider)->get(route('siswa.klaim.index'))
            ->assertOk()->assertDontSee('Bukti dan ciri khusus');
    }

    public function test_both_parties_must_confirm_handover_before_owner_can_complete_posting(): void
    {
        Notification::fake();
        $owner = User::factory()->create(['role' => 'student']);
        $claimant = User::factory()->create(['role' => 'student']);
        $admin = User::factory()->create(['role' => 'admin']);
        $report = $this->createReport($owner, 'published', 'ditemukan');
        $claim = $this->createClaim($report, $claimant, 'approved', $admin->id);

        $this->actingAs($owner)->post(route('siswa.laporan.complete', $report))->assertForbidden();

        $this->actingAs($claimant)->post(route('siswa.klaim.handover', $claim))
            ->assertRedirect(route('siswa.klaim.index'))->assertSessionHas('success');

        $claim->refresh();
        $this->assertNotNull($claim->pengaju_confirmed_at);
        $this->assertNull($claim->pelapor_confirmed_at);
        $this->assertDatabaseHas('laporans', ['id' => $report->id, 'status' => 'published']);
        $this->actingAs($owner)->post(route('siswa.laporan.complete', $report))->assertForbidden();

        $this->actingAs($owner)->post(route('siswa.klaim.handover', $claim))->assertRedirect();
        $claim->refresh();
        $this->assertNotNull($claim->pelapor_confirmed_at);
        $this->assertDatabaseHas('laporans', ['id' => $report->id, 'status' => 'published']);

        $this->post(route('siswa.laporan.complete', $report))
            ->assertRedirect(route('siswa.laporan.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('laporans', ['id' => $report->id, 'status' => 'completed']);
        $this->assertDatabaseHas('klaims', ['id' => $claim->id, 'status_klaim' => 'approved']);
        $this->assertDatabaseCount('laporans', 1);

        $this->actingAs(User::factory()->create(['role' => 'student']))
            ->get(route('siswa.barang.index'))
            ->assertOk()->assertDontSee('Barang Temuan Uji');

        $this->actingAs($owner)->get(route('siswa.laporan.index'))
            ->assertOk()->assertSee('Barang Temuan Uji')->assertSee('Postingan telah diselesaikan');
    }

    public function test_claimant_cannot_confirm_twice_and_cannot_confirm_an_unapproved_claim(): void
    {
        $owner = User::factory()->create(['role' => 'student']);
        $claimant = User::factory()->create(['role' => 'student']);
        $pending = $this->createClaim($this->createReport($owner, 'published', 'ditemukan'), $claimant);

        $this->actingAs($claimant)->post(route('siswa.klaim.handover', $pending))->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $approved = $this->createClaim($this->createReport($owner, 'published', 'ditemukan'), $claimant, 'approved', $admin->id);
        $this->post(route('siswa.klaim.handover', $approved))->assertRedirect();
        $this->post(route('siswa.klaim.handover', $approved))->assertSessionHasErrors('handover');
    }

    private function createReport(User $owner, string $status, string $type): Laporan
    {
        $barang = Barang::create([
            'nama_barang' => 'Barang Temuan Uji',
            'kategori' => 'Aksesori',
            'deskripsi' => 'Barang untuk menguji alur klaim dan penyerahan.',
        ]);

        return Laporan::create([
            'barang_id' => $barang->id,
            'user_id' => $owner->id,
            'jenis_laporan' => $type,
            'lokasi' => 'Perpustakaan',
            'tanggal_kejadian' => now()->subDay()->toDateString(),
            'tanggal_laporan' => now()->toDateString(),
            'status' => $status,
        ]);
    }

    private function createClaim(Laporan $report, User $claimant, string $status = 'pending', ?int $adminId = null): Klaim
    {
        return Klaim::create([
            'laporan_id' => $report->id,
            'user_id' => $claimant->id,
            'admin_id' => $adminId,
            'tanggal_klaim' => now()->toDateString(),
            'status_klaim' => $status,
            'keterangan' => 'Bukti dan ciri khusus yang hanya diketahui pemilik.',
        ]);
    }
}
