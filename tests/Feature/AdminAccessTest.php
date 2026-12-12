<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Donasi;
use App\Models\Kategori;
use App\Models\PengajuanTukarTambah;
use App\Models\Pengguna;
use App\Models\Transaksi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_regular_user_is_forbidden_from_admin_dashboard(): void
    {
        $pengguna = Pengguna::factory()->create(['role' => 'pengguna']);

        $this->actingAs($pengguna)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_open_admin_dashboard(): void
    {
        $admin = Pengguna::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin');
    }

    public function test_admin_can_open_all_admin_pages(): void
    {
        $admin = Pengguna::factory()->create(['role' => 'admin']);

        foreach ([
            'admin.pengguna',
            'admin.barang',
            'admin.transaksi',
            'admin.donasi',
            'admin.pengaduan',
        ] as $routeName) {
            $this->actingAs($admin)
                ->get(route($routeName))
                ->assertOk();
        }
    }

    public function test_admin_transaction_summary_counts_requests_separately_and_omits_the_broken_modal(): void
    {
        $admin = Pengguna::factory()->create(['role' => 'admin']);
        $pengaju = Pengguna::factory()->create();
        $pemilik = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $pengajuanPertama = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
        ]);
        PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
        ]);
        Transaksi::create([
            'id_pengajuan' => $pengajuanPertama->id_pengajuan,
            'alamat_pengiriman' => 'Jl. Test',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.transaksi'))
            ->assertOk()
            ->assertViewHas('totalPengajuan', 2)
            ->assertViewHas('totalTransaksi', 1)
            ->assertDontSee('statusModal')
            ->assertDontSee('saveStatus()');
    }

    public function test_admin_barang_list_paginates_and_only_links_available_item_details(): void
    {
        $admin = Pengguna::factory()->create(['role' => 'admin']);
        $pemilik = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        Barang::factory()->count(19)->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDitukar = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'status_barang' => 'Ditukar',
        ]);
        $barangTersedia = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'status_barang' => 'Tersedia',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.barang'));
        $barang = $response->viewData('barang');

        $response->assertOk()
            ->assertSee('href="'.route('barang.show', $barangTersedia).'"', false)
            ->assertDontSee('href="'.route('barang.show', $barangDitukar).'"', false);
        $this->assertSame(20, $barang->count());
        $this->assertSame(21, $barang->total());
    }

    public function test_admin_user_list_paginates_and_displays_the_account_role(): void
    {
        $admin = Pengguna::factory()->create(['role' => 'admin']);
        Pengguna::factory()->count(21)->create();

        $response = $this->actingAs($admin)->get(route('admin.pengguna'));
        $pengguna = $response->viewData('pengguna');

        $response->assertOk()
            ->assertSee('PERAN')
            ->assertSee('Pengguna')
            ->assertDontSee('TANGGAL BERGABUNG');
        $this->assertSame(20, $pengguna->count());
        $this->assertSame(22, $pengguna->total());
    }

    public function test_admin_transaction_list_is_paginated(): void
    {
        $admin = Pengguna::factory()->create(['role' => 'admin']);
        $pengaju = Pengguna::factory()->create();
        $pemilik = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);

        for ($index = 0; $index < 21; $index++) {
            $pengajuan = PengajuanTukarTambah::create([
                'id_pengguna' => $pengaju->id_pengguna,
                'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
                'id_barang_diminta' => $barangDiminta->id_barang,
            ]);

            Transaksi::create([
                'id_pengajuan' => $pengajuan->id_pengajuan,
                'alamat_pengiriman' => 'Jl. Test',
            ]);
        }

        $response = $this->actingAs($admin)->get(route('admin.transaksi'));
        $transaksi = $response->viewData('transaksi');

        $response->assertOk();
        $this->assertSame(20, $transaksi->count());
        $this->assertSame(21, $transaksi->total());
    }

    public function test_completing_transaction_verifies_donation_and_archives_both_items(): void
    {
        $admin = Pengguna::factory()->create(['role' => 'admin']);
        $pengaju = Pengguna::factory()->create();
        $pemilik = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'uang_tambahan' => 100000,
            'status_pengajuan' => 'Diproses',
        ]);
        $transaksi = Transaksi::create([
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'alamat_pengiriman' => 'Jl. Test',
            'uang_tambahan' => 100000,
            'biaya_pengiriman' => 15000,
            'biaya_proteksi' => 5000,
            'persentase_donasi' => 5,
            'jumlah_donasi' => 6000,
            'total_bayar' => 126000,
            'status_transaksi' => 'Diproses',
        ]);
        $donasi = Donasi::create([
            'id_transaksi' => $transaksi->id_transaksi,
            'persentase_donasi' => 5,
            'jumlah_donasi' => 6000,
            'status_donasi' => 'Menunggu',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.transaksi.status', $transaksi), [
                'status' => 'Selesai',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('transaksi', [
            'id_transaksi' => $transaksi->id_transaksi,
            'status_transaksi' => 'Selesai',
        ]);
        $this->assertDatabaseHas('donasi', [
            'id_donasi' => $donasi->id_donasi,
            'status_donasi' => 'Menunggu',
            'jumlah_donasi' => 6000,
        ]);
        $this->assertDatabaseHas('pengajuan_tukar_tambah', [
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'status_pengajuan' => 'Selesai',
        ]);
        $this->assertDatabaseHas('barang', [
            'id_barang' => $barangDitawarkan->id_barang,
            'status_barang' => 'Ditukar',
        ]);
        $this->assertDatabaseHas('barang', [
            'id_barang' => $barangDiminta->id_barang,
            'status_barang' => 'Ditukar',
        ]);

        $this->get(route('donation'))
            ->assertOk()
            ->assertSee('Total Donasi Terkumpul')
            ->assertSee('Rp6.000')
            ->assertSee('Total Penyaluran')
            ->assertSee('Rp0');
    }

    public function test_admin_can_verify_donation_with_recipient_and_proof(): void
    {
        Storage::fake('public');
        $admin = Pengguna::factory()->create(['role' => 'admin']);
        $pengaju = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
        ]);
        $transaksi = Transaksi::create([
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'alamat_pengiriman' => 'Jl. Test',
            'status_transaksi' => 'Diproses',
        ]);
        $donasi = Donasi::create([
            'id_transaksi' => $transaksi->id_transaksi,
            'jumlah_donasi' => 5000,
            'status_donasi' => 'Menunggu',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.donasi.status', $donasi), [
                'status' => 'Terverifikasi',
                'penerima' => 'Panti Asuhan',
                'bukti_donasi' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
            ])
            ->assertUnprocessable();
        $this->assertDatabaseHas('donasi', [
            'id_donasi' => $donasi->id_donasi,
            'status_donasi' => 'Menunggu',
        ]);

        $transaksi->update([
            'status_transaksi' => 'Selesai',
            'tanggal_selesai' => now(),
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.donasi.status', $donasi), [
                'status' => 'Terverifikasi',
                'penerima' => 'Panti Asuhan',
            ])
            ->assertSessionHasErrors('bukti_donasi');
        $this->assertDatabaseHas('donasi', [
            'id_donasi' => $donasi->id_donasi,
            'status_donasi' => 'Menunggu',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.donasi.status', $donasi), [
                'status' => 'Terverifikasi',
                'penerima' => 'Panti Asuhan',
                'bukti_donasi' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect();

        $donasi->refresh();
        $this->assertSame('Terverifikasi', $donasi->status_donasi);
        $this->assertSame('Panti Asuhan', $donasi->penerima);
        $this->assertNotNull($donasi->bukti_donasi);
        Storage::disk('public')->assertExists($donasi->bukti_donasi);

        $this->get(route('donation'))
            ->assertOk()
            ->assertSee('Panti Asuhan')
            ->assertSee('5.000');
    }

    public function test_waiting_donation_is_not_shown_on_public_donation_page(): void
    {
        $pengaju = Pengguna::factory()->create();
        $pemilik = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
        ]);
        $transaksi = Transaksi::create([
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'alamat_pengiriman' => 'Jl. Test',
        ]);
        Donasi::create([
            'id_transaksi' => $transaksi->id_transaksi,
            'jumlah_donasi' => 7500,
            'penerima' => 'Menunggu Verifikasi',
            'status_donasi' => 'Menunggu',
        ]);

        $this->get(route('donation'))
            ->assertOk()
            ->assertDontSee('Menunggu Verifikasi')
            ->assertDontSee('7.500');
    }
}
