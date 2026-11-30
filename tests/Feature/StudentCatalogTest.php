<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_uses_database_counts_and_recent_reports(): void
    {
        $student = User::factory()->create(['nama' => 'Nadia Siswa']);
        $this->createReport($student, ['nama_barang' => 'Payung Biru', 'jenis_laporan' => 'hilang']);
        $this->createReport($student, ['nama_barang' => 'Kotak Pensil', 'jenis_laporan' => 'ditemukan']);

        $this->actingAs($student)
            ->get(route('dashboard.siswa'))
            ->assertOk()
            ->assertSee('Halo, Nadia Siswa')
            ->assertSee('Payung Biru')
            ->assertSee('Kotak Pensil')
            ->assertSee('Semua barang')
            ->assertSee('Riwayat laporan');
    }

    public function test_all_lost_and_found_listings_read_reports_from_the_database(): void
    {
        $student = User::factory()->create();
        $this->createReport($student, ['nama_barang' => 'Kunci Loker', 'jenis_laporan' => 'hilang']);
        $this->createReport($student, ['nama_barang' => 'Botol Minum', 'jenis_laporan' => 'ditemukan']);

        $this->actingAs($student)->get(route('siswa.barang.index'))
            ->assertOk()->assertSee('Kunci Loker')->assertSee('Botol Minum');

        $this->get(route('siswa.barang.hilang'))
            ->assertOk()->assertSee('Kunci Loker')->assertDontSee('Botol Minum');

        $this->get(route('siswa.barang.ditemukan'))
            ->assertOk()->assertSee('Botol Minum')->assertDontSee('Kunci Loker');
    }

    public function test_search_category_type_and_status_filters_are_applied_to_database_queries(): void
    {
        $student = User::factory()->create();
        $this->createReport($student, [
            'nama_barang' => 'Dompet Kulit',
            'kategori' => 'Aksesori',
            'jenis_laporan' => 'hilang',
            'status' => 'published',
        ]);
        $this->createReport($student, [
            'nama_barang' => 'Dompet Kecil',
            'kategori' => 'Aksesori',
            'jenis_laporan' => 'hilang',
            'status' => 'pending',
        ]);
        $this->createReport($student, [
            'nama_barang' => 'Dompet Kartu',
            'kategori' => 'Dokumen',
            'jenis_laporan' => 'hilang',
            'status' => 'published',
        ]);

        $this->actingAs($student)->get(route('siswa.barang.index', [
            'q' => 'Dompet',
            'kategori' => 'Aksesori',
            'jenis' => 'hilang',
            'status' => 'published',
        ]))->assertOk()
            ->assertSee('Dompet Kulit')
            ->assertDontSee('Dompet Kecil')
            ->assertDontSee('Dompet Kartu');
    }

    public function test_catalog_is_paginated_and_ordered_by_latest_event_date(): void
    {
        $student = User::factory()->create();

        for ($day = 1; $day <= 10; $day++) {
            $this->createReport($student, [
                'nama_barang' => 'Barang Uji '.$day,
                'tanggal_kejadian' => now()->subDays($day)->toDateString(),
            ]);
        }

        $this->actingAs($student)->get(route('siswa.barang.index'))
            ->assertOk()
            ->assertSee('Barang Uji 1')
            ->assertDontSee('Barang Uji 10')
            ->assertSee('page=2');

        $this->get(route('siswa.barang.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Barang Uji 10');
    }

    public function test_detail_hides_reporter_identity_and_only_offers_eligible_claim_prompt(): void
    {
        $owner = User::factory()->create(['nama' => 'Identitas Rahasia']);
        $viewer = User::factory()->create();
        $report = $this->createReport($owner, [
            'nama_barang' => 'Jaket Olahraga',
            'jenis_laporan' => 'ditemukan',
            'status' => 'published',
        ]);

        $this->actingAs($viewer)->get(route('siswa.barang.show', $report))
            ->assertOk()
            ->assertSee('Jaket Olahraga')
            ->assertSee('Siswa SMK Global Indonesia')
            ->assertSee('Ajukan klaim')
            ->assertDontSee('Identitas Rahasia');

        $this->actingAs($owner)->get(route('siswa.barang.show', $report))
            ->assertOk()
            ->assertSee('Anda')
            ->assertSee('Laporan milik Anda')
            ->assertDontSee('Ajukan klaim');
    }

    public function test_admin_cannot_access_student_catalog_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('dashboard.siswa'))->assertForbidden();
        $this->get(route('siswa.barang.index'))->assertForbidden();
    }

    private function createReport(User $reporter, array $overrides = []): Laporan
    {
        $barang = Barang::create([
            'nama_barang' => $overrides['nama_barang'] ?? 'Barang Contoh',
            'kategori' => $overrides['kategori'] ?? 'Perlengkapan sekolah',
            'merk' => $overrides['merk'] ?? null,
            'deskripsi' => $overrides['deskripsi'] ?? 'Deskripsi barang untuk pengujian.',
        ]);

        return Laporan::create([
            'barang_id' => $barang->id,
            'user_id' => $reporter->id,
            'jenis_laporan' => $overrides['jenis_laporan'] ?? 'hilang',
            'lokasi' => $overrides['lokasi'] ?? 'Perpustakaan',
            'tanggal_kejadian' => $overrides['tanggal_kejadian'] ?? now()->toDateString(),
            'tanggal_laporan' => now()->toDateString(),
            'status' => $overrides['status'] ?? 'published',
        ]);
    }
}
