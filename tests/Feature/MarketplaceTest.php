<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Chat;
use App\Models\Donasi;
use App\Models\Kategori;
use App\Models\PengajuanTukarTambah;
use App\Models\Pengguna;
use App\Models\Transaksi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_catalog_render_available_database_items(): void
    {
        $kategori = Kategori::factory()->create(['nama_kategori' => 'Fashion']);
        $barang = Barang::factory()->create([
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Jaket Denim',
        ]);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Jaket Denim');

        $this->get(route('catalog', ['kategori' => $kategori->id_kategori, 'q' => 'Jaket']))
            ->assertOk()
            ->assertSee('Jaket Denim');

        $this->get(route('catalog', ['q' => 'Tidak Ada']))
            ->assertOk()
            ->assertDontSee('Jaket Denim');
    }

    public function test_authenticated_user_can_create_a_barang(): void
    {
        $pengguna = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();

        $response = $this->actingAs($pengguna)->post(route('barang.store'), [
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Tas Kanvas',
            'deskripsi' => 'Kondisi masih bagus.',
            'kondisi' => 'Baik',
            'nilai_barang' => 125000,
            'jumlah' => 1,
        ]);

        $barang = Barang::where('nama_barang', 'Tas Kanvas')->firstOrFail();

        $response->assertRedirect(route('barang.show', $barang));
        $this->assertDatabaseHas('barang', [
            'id_barang' => $barang->id_barang,
            'id_pengguna' => $pengguna->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'status_barang' => 'Tersedia',
        ]);
    }

    public function test_guest_cannot_create_a_barang(): void
    {
        $response = $this->post(route('barang.store'), []);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('barang', 0);
    }

    public function test_owner_can_archive_their_barang_upload_from_the_catalog(): void
    {
        $pemilik = Pengguna::factory()->create();
        $pengaju = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barang = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Tas untuk Dihapus',
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barang->id_barang,
            'status_pengajuan' => 'Menunggu',
        ]);

        $this->actingAs($pemilik)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Hapus Unggahan');

        $this->actingAs($pemilik)
            ->delete(route('barang.destroy', $barang))
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('barang', [
            'id_barang' => $barang->id_barang,
            'status_barang' => 'Dihapus',
        ]);
        $this->assertModelExists($pengajuan);

        $this->get(route('catalog'))
            ->assertOk()
            ->assertDontSee('Tas untuk Dihapus');
    }

    public function test_user_cannot_archive_another_users_barang(): void
    {
        $pemilik = Pengguna::factory()->create();
        $penggunaLain = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barang = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);

        $this->actingAs($penggunaLain)
            ->delete(route('barang.destroy', $barang))
            ->assertNotFound();

        $this->assertDatabaseHas('barang', [
            'id_barang' => $barang->id_barang,
            'status_barang' => 'Tersedia',
        ]);
    }

    public function test_guest_cannot_archive_a_barang_upload(): void
    {
        $barang = Barang::factory()->create();

        $this->delete(route('barang.destroy', $barang))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('barang', [
            'id_barang' => $barang->id_barang,
            'status_barang' => 'Tersedia',
        ]);
    }

    public function test_authenticated_user_can_open_barang_creation_form(): void
    {
        $pengguna = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create(['nama_kategori' => 'Buku']);

        $this->actingAs($pengguna)
            ->get(route('barang.create'))
            ->assertOk()
            ->assertSee('Tambah Barang')
            ->assertSee('Buku');
    }

    public function test_default_categories_are_available_in_barang_form_after_seeding(): void
    {
        $this->seed();
        $pengguna = Pengguna::factory()->create();

        $response = $this->actingAs($pengguna)->get(route('barang.create'));

        $response->assertOk()
            ->assertSee('Fashion')
            ->assertSee('Elektronik')
            ->assertSee('Buku')
            ->assertSee('Rumah');
        $this->assertDatabaseCount('kategori', 4);
    }

    public function test_barang_detail_shows_the_users_available_offer_items(): void
    {
        $pemilik = Pengguna::factory()->create();
        $pengaju = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Barang Tujuan',
        ]);
        Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Barang Saya',
        ]);

        $this->actingAs($pengaju)
            ->get(route('barang.show', $barangDiminta))
            ->assertOk()
            ->assertSee('Barang Tujuan')
            ->assertSee('Barang Saya')
            ->assertSee('Ajukan Tukar Tambah');
    }

    public function test_barang_detail_shows_incoming_requests_and_chat_for_owner(): void
    {
        $pemilik = Pengguna::factory()->create(['nama' => 'Pemilik Detail']);
        $pengaju = Pengguna::factory()->create(['nama' => 'Pengaju Detail']);
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Barang Milik Saya',
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Barang Yang Ditawarkan',
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'status_pengajuan' => 'Menunggu',
        ]);

        $this->actingAs($pemilik)
            ->get(route('barang.show', $barangDiminta))
            ->assertOk()
            ->assertSee('Lihat 1 pengajuan untuk barang ini')
            ->assertSee('Pengaju Detail')
            ->assertSee('Barang Yang Ditawarkan')
            ->assertSee(route('pengajuan.chat.show', $pengajuan))
            ->assertSee('Terima Deal');
    }

    public function test_barang_detail_shows_my_requests_and_chat_for_requester(): void
    {
        $pemilik = Pengguna::factory()->create();
        $pengaju = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Barang Lain',
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Barang Milik Pengaju',
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'status_pengajuan' => 'Menunggu',
        ]);

        $this->actingAs($pengaju)
            ->get(route('barang.show', $barangDiminta))
            ->assertOk()
            ->assertSee('Pengajuan: Menunggu')
            ->assertSee('Chat Pemilik')
            ->assertSee('Barang Milik Pengaju')
            ->assertSee(route('barang.chat.store', $barangDiminta))
            ->assertDontSee('Pengajuan Saya untuk Barang Ini');
    }

    public function test_wishlist_adds_and_removes_barang_from_the_session(): void
    {
        $barang = Barang::factory()->create();

        $this->post(route('wishlist.store', $barang))
            ->assertRedirect();
        $this->get(route('wishlist'))
            ->assertOk()
            ->assertSee($barang->nama_barang);

        $this->delete(route('wishlist.destroy', $barang))
            ->assertRedirect();
        $this->get(route('wishlist'))
            ->assertOk()
            ->assertDontSee($barang->nama_barang);
    }

    public function test_pengguna_can_submit_a_trade_request_with_their_own_barang(): void
    {
        $pemilikBarangDiminta = Pengguna::factory()->create();
        $pengaju = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilikBarangDiminta->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Barang Diminta',
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Barang Ditawarkan',
        ]);

        $response = $this->actingAs($pengaju)->post(route('pengajuan.store', $barangDiminta), [
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'uang_tambahan' => 50000,
        ]);

        $pengajuan = PengajuanTukarTambah::query()->firstOrFail();
        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success', 'Pengajuan tukar tambah berhasil dikirim.');
        $this->assertDatabaseHas('pengajuan_tukar_tambah', [
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'uang_tambahan' => 50000,
            'status_pengajuan' => 'Menunggu',
        ]);
        $this->assertDatabaseCount('chat', 0);
    }

    public function test_pengguna_cannot_offer_barang_owned_by_another_user(): void
    {
        $pemilik = Pengguna::factory()->create();
        $pengaju = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);

        $response = $this->actingAs($pengaju)
            ->from(route('barang.show', $barangDiminta))
            ->post(route('pengajuan.store', $barangDiminta), [
                'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            ]);

        $response->assertRedirect(route('barang.show', $barangDiminta));
        $response->assertSessionHasErrors('id_barang_ditawarkan');
        $this->assertDatabaseCount('pengajuan_tukar_tambah', 0);
    }

    public function test_owner_can_deal_with_an_incoming_pending_request(): void
    {
        $pemilik = Pengguna::factory()->create();
        $pengaju = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'status_pengajuan' => 'Menunggu',
        ]);

        $this->actingAs($pemilik)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Deal');

        $this->actingAs($pemilik)
            ->post(route('pengajuan.deal', $pengajuan))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('success', 'Deal berhasil disetujui.');

        $this->assertDatabaseHas('pengajuan_tukar_tambah', [
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'status_pengajuan' => 'Disetujui',
        ]);
    }

    public function test_only_owner_can_deal_with_an_incoming_request(): void
    {
        $pemilik = Pengguna::factory()->create();
        $pengaju = Pengguna::factory()->create();
        $penggunaLain = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'status_pengajuan' => 'Menunggu',
        ]);

        $this->actingAs($penggunaLain)
            ->post(route('pengajuan.deal', $pengajuan))
            ->assertNotFound();

        $this->assertDatabaseHas('pengajuan_tukar_tambah', [
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'status_pengajuan' => 'Menunggu',
        ]);
    }

    public function test_deal_cannot_be_applied_to_a_request_that_is_not_pending(): void
    {
        $pemilik = Pengguna::factory()->create();
        $pengaju = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'status_pengajuan' => 'Disetujui',
        ]);

        $this->actingAs($pemilik)
            ->post(route('pengajuan.deal', $pengajuan))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('deal');

        $this->assertDatabaseHas('pengajuan_tukar_tambah', [
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'status_pengajuan' => 'Disetujui',
        ]);
    }

    public function test_guest_cannot_deal_with_an_incoming_request(): void
    {
        $pemilik = Pengguna::factory()->create();
        $pengaju = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'status_pengajuan' => 'Menunggu',
        ]);

        $this->post(route('pengajuan.deal', $pengajuan))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('pengajuan_tukar_tambah', [
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'status_pengajuan' => 'Menunggu',
        ]);
    }

    public function test_buyer_can_start_direct_chat_from_item_detail_without_creating_trade_request(): void
    {
        $pemilik = Pengguna::factory()->create(['nama' => 'Pemilik Barang']);
        $pembeli = Pengguna::factory()->create(['nama' => 'Penanya Barang']);
        $kategori = Kategori::factory()->create();
        $barang = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Jaket Biru',
        ]);

        $this->actingAs($pembeli)
            ->get(route('barang.show', $barang))
            ->assertOk()
            ->assertSee('Chat Pemilik')
            ->assertSee(route('barang.chat.store', $barang));

        $response = $this->actingAs($pembeli)
            ->post(route('barang.chat.store', $barang));
        $chat = Chat::query()->firstOrFail();
        $response->assertRedirect(route('chat.show', $chat));
        $this->assertDatabaseCount('pengajuan_tukar_tambah', 0);
        $this->assertDatabaseHas('chat', [
            'id_chat' => $chat->id_chat,
            'id_pengajuan' => null,
            'id_barang' => $barang->id_barang,
            'id_pengguna_pemulai' => $pembeli->id_pengguna,
        ]);

        $this->actingAs($pembeli)
            ->post(route('chat.store', $chat), ['isi_pesan' => 'Masih tersedia?'])
            ->assertRedirect(route('chat.show', $chat));
        $this->actingAs($pemilik)
            ->post(route('chat.store', $chat), ['isi_pesan' => 'Ya, masih ada.'])
            ->assertRedirect(route('chat.show', $chat));
        $this->actingAs($pembeli)
            ->get(route('chat.show', $chat))
            ->assertOk()
            ->assertSee('Jaket Biru')
            ->assertSee('Masih tersedia?')
            ->assertSee('Ya, masih ada.');
    }

    public function test_unrelated_user_cannot_access_direct_item_chat(): void
    {
        $pemilik = Pengguna::factory()->create();
        $pemulai = Pengguna::factory()->create();
        $penggunaLain = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barang = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $chat = Chat::create([
            'id_barang' => $barang->id_barang,
            'id_pengguna_pemulai' => $pemulai->id_pengguna,
        ]);

        $this->actingAs($penggunaLain)
            ->get(route('chat.show', $chat))
            ->assertNotFound();
        $this->actingAs($penggunaLain)
            ->post(route('chat.store', $chat), ['isi_pesan' => 'Tidak sah'])
            ->assertNotFound();
        $this->assertDatabaseCount('pesan_chat', 0);
    }

    public function test_trade_participants_can_exchange_messages_in_their_chat(): void
    {
        $pemilik = Pengguna::factory()->create(['nama' => 'Pemilik Barang']);
        $pengaju = Pengguna::factory()->create(['nama' => 'Pengaju Tukar']);
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Jaket Pemilik',
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Tas Pengaju',
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'uang_tambahan' => 25000,
            'status_pengajuan' => 'Menunggu',
        ]);

        $this->actingAs($pengaju)
            ->post(route('pengajuan.chat.store', $pengajuan), ['isi_pesan' => 'Apakah bisa bertemu akhir pekan?'])
            ->assertRedirect(route('pengajuan.chat.show', $pengajuan));

        $this->actingAs($pemilik)
            ->post(route('pengajuan.chat.store', $pengajuan), ['isi_pesan' => 'Bisa, hari Sabtu ya.'])
            ->assertRedirect(route('pengajuan.chat.show', $pengajuan));

        $this->actingAs($pemilik)
            ->get(route('pengajuan.chat.show', $pengajuan))
            ->assertOk()
            ->assertSee('Pengaju Tukar')
            ->assertSee('Apakah bisa bertemu akhir pekan?');

        $this->actingAs($pengaju)
            ->get(route('pengajuan.chat.show', $pengajuan))
            ->assertOk()
            ->assertSee('Jaket Pemilik')
            ->assertSee('Tas Pengaju')
            ->assertSee('Apakah bisa bertemu akhir pekan?')
            ->assertSee('Bisa, hari Sabtu ya.')
            ->assertSee('Pemilik Barang');

        $this->actingAs($pemilik)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pengajuan untuk Barangmu')
            ->assertSee(route('pengajuan.chat.show', $pengajuan));

        $chat = Chat::query()->firstOrFail();
        $this->assertDatabaseCount('chat', 1);
        $this->assertDatabaseHas('pesan_chat', [
            'id_chat' => $chat->id_chat,
            'id_pengguna' => $pengaju->id_pengguna,
            'isi_pesan' => 'Apakah bisa bertemu akhir pekan?',
        ]);
        $this->assertDatabaseHas('pesan_chat', [
            'id_chat' => $chat->id_chat,
            'id_pengguna' => $pemilik->id_pengguna,
            'isi_pesan' => 'Bisa, hari Sabtu ya.',
        ]);
    }

    public function test_unrelated_user_cannot_view_or_send_trade_chat_messages(): void
    {
        $pemilik = Pengguna::factory()->create();
        $pengaju = Pengguna::factory()->create();
        $penggunaLain = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'uang_tambahan' => 0,
            'status_pengajuan' => 'Menunggu',
        ]);

        $this->actingAs($penggunaLain)
            ->get(route('pengajuan.chat.show', $pengajuan))
            ->assertNotFound();

        $this->actingAs($penggunaLain)
            ->post(route('pengajuan.chat.store', $pengajuan), ['isi_pesan' => 'Pesan tidak sah'])
            ->assertNotFound();

        $this->assertDatabaseCount('chat', 0);
        $this->assertDatabaseCount('pesan_chat', 0);
    }

    public function test_guest_cannot_access_trade_chat(): void
    {
        $pemilik = Pengguna::factory()->create();
        $pengaju = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'uang_tambahan' => 0,
            'status_pengajuan' => 'Menunggu',
        ]);

        $this->get(route('pengajuan.chat.show', $pengajuan))
            ->assertRedirect(route('login'));

        $this->post(route('pengajuan.chat.store', $pengajuan), ['isi_pesan' => 'Halo'])
            ->assertRedirect(route('login'));
    }

    public function test_trade_chat_rejects_empty_message(): void
    {
        $pemilik = Pengguna::factory()->create();
        $pengaju = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'uang_tambahan' => 0,
            'status_pengajuan' => 'Menunggu',
        ]);

        $this->actingAs($pengaju)
            ->post(route('pengajuan.chat.store', $pengajuan), ['isi_pesan' => ''])
            ->assertSessionHasErrors('isi_pesan');

        $this->assertDatabaseCount('chat', 0);
        $this->assertDatabaseCount('pesan_chat', 0);
    }

    public function test_approved_trade_applicant_can_checkout_and_open_transaction_details(): void
    {
        $pemilik = Pengguna::factory()->create();
        $pemilik->update([
            'no_hp' => '081111111111',
            'alamat' => 'Jl. Pemilik No. 1, Bandung',
            'kode_pos' => '40111',
        ]);
        $pengaju = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Jaket Denim',
            'nilai_barang' => 200000,
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Sepatu Bekas',
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'uang_tambahan' => 100000,
            'status_pengajuan' => 'Disetujui',
        ]);

        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test',
            'services.midtrans.is_production' => false,
            'services.biteship.api_key' => 'biteship_test',
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'api.biteship.com/v1/rates/couriers' => Http::sequence()
                ->push(['success' => true, 'pricing' => [[
                    'courier_code' => 'jne',
                    'courier_service_code' => 'reg',
                    'courier_name' => 'JNE Regular',
                    'price' => 8000,
                    'duration' => '2-3 days',
                    'available_collection_method' => ['pickup'],
                ]]])
                ->push(['success' => true, 'pricing' => [[
                    'courier_code' => 'jne',
                    'courier_service_code' => 'reg',
                    'courier_name' => 'JNE Regular',
                    'price' => 9000,
                    'duration' => '2-3 days',
                    'available_collection_method' => ['pickup'],
                ]]]),
            'app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-test-token',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-test-token',
            ], 201),
        ]);

        $this->actingAs($pengaju)
            ->get(route('transaksi.checkout', $pengajuan))
            ->assertOk()
            ->assertSee('Kedua barang akan dikirim')
            ->assertSee('Hitung Ongkir Kedua Paket');

        $this->actingAs($pengaju)
            ->get(route('pengajuan.index'))
            ->assertOk()
            ->assertSee(route('transaksi.checkout', $pengajuan))
            ->assertSee('Checkout & Buat Transaksi');

        $this->actingAs($pengaju)
            ->post(route('transaksi.quote', $pengajuan), [
                'alamat_pengiriman' => 'Jl. Merdeka No. 10, Bandung',
                'no_hp_pengiriman' => '081234567890',
                'kode_pos_pengiriman' => '40112',
                'berat_barang_diminta' => 1000,
                'berat_barang_ditawarkan' => 1200,
            ])
            ->assertRedirect(route('transaksi.checkout', $pengajuan));

        $this->actingAs($pengaju)
            ->post(route('transaksi.store', $pengajuan), [
                'kurir_barang_diminta' => hash('sha256', 'jne|reg|8000|2-3 days|pickup'),
                'kurir_barang_ditawarkan' => hash('sha256', 'jne|reg|9000|2-3 days|pickup'),
            ])
            ->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-test-token');

        $transaksi = Transaksi::query()->firstOrFail();
        $this->assertDatabaseHas('transaksi', [
            'id_transaksi' => $transaksi->id_transaksi,
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'alamat_pengiriman' => 'Jl. Merdeka No. 10, Bandung',
            'uang_tambahan' => 100000,
            'biaya_pengiriman' => 17000,
            'biaya_proteksi' => 5000,
            'persentase_donasi' => 5,
            'jumlah_donasi' => 6100,
            'total_bayar' => 128100,
            'status_transaksi' => 'Diproses',
            'status_pembayaran' => 'Menunggu Pembayaran',
        ]);
        $this->assertDatabaseHas('donasi', [
            'id_transaksi' => $transaksi->id_transaksi,
            'persentase_donasi' => 5,
            'jumlah_donasi' => 6100,
        ]);
        $this->assertDatabaseHas('pengajuan_tukar_tambah', [
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'status_pengajuan' => 'Diproses',
        ]);

        $this->actingAs($pengaju)
            ->get(route('transaksi'))
            ->assertOk()
            ->assertSee('Jaket Denim')
            ->assertSee('Diproses');

        $this->actingAs($pengaju)
            ->get(route('transaksi.show', $transaksi))
            ->assertOk()
            ->assertSee('Jl. Merdeka No. 10, Bandung');
    }

    public function test_checkout_calculates_donation_from_shipping_and_protection_when_no_cash_is_added(): void
    {
        $pemilik = Pengguna::factory()->create();
        $pemilik->update([
            'no_hp' => '081111111111',
            'alamat' => 'Jl. Pemilik No. 1, Bandung',
            'kode_pos' => '40111',
        ]);
        $pengaju = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'uang_tambahan' => 0,
            'status_pengajuan' => 'Disetujui',
        ]);

        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test',
            'services.midtrans.is_production' => false,
            'services.biteship.api_key' => 'biteship_test',
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'api.biteship.com/v1/rates/couriers' => Http::sequence()
                ->push(['success' => true, 'pricing' => [[
                    'courier_code' => 'jne',
                    'courier_service_code' => 'reg',
                    'courier_name' => 'JNE Regular',
                    'price' => 10000,
                    'duration' => '2-3 days',
                    'available_collection_method' => ['pickup'],
                ]]])
                ->push(['success' => true, 'pricing' => [[
                    'courier_code' => 'jne',
                    'courier_service_code' => 'reg',
                    'courier_name' => 'JNE Regular',
                    'price' => 10000,
                    'duration' => '2-3 days',
                    'available_collection_method' => ['pickup'],
                ]]]),
            'app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-test-token',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-test-token',
            ], 201),
        ]);

        $this->actingAs($pengaju)
            ->post(route('transaksi.quote', $pengajuan), [
                'alamat_pengiriman' => 'Jl. Merdeka No. 10, Bandung',
                'no_hp_pengiriman' => '081234567890',
                'kode_pos_pengiriman' => '40112',
                'berat_barang_diminta' => 1000,
                'berat_barang_ditawarkan' => 1000,
            ])
            ->assertRedirect(route('transaksi.checkout', $pengajuan));

        $this->actingAs($pengaju)
            ->post(route('transaksi.store', $pengajuan), [
                'kurir_barang_diminta' => hash('sha256', 'jne|reg|10000|2-3 days|pickup'),
                'kurir_barang_ditawarkan' => hash('sha256', 'jne|reg|10000|2-3 days|pickup'),
            ])
            ->assertRedirect();

        $transaksi = Transaksi::query()->firstOrFail();
        $this->assertDatabaseHas('transaksi', [
            'id_transaksi' => $transaksi->id_transaksi,
            'uang_tambahan' => 0,
            'biaya_pengiriman' => 20000,
            'jumlah_donasi' => 1250,
            'total_bayar' => 26250,
        ]);
        $this->assertDatabaseHas('donasi', [
            'id_transaksi' => $transaksi->id_transaksi,
            'jumlah_donasi' => 1250,
            'status_donasi' => 'Menunggu',
        ]);
    }

    public function test_requested_item_owner_cannot_checkout_or_create_the_transaction(): void
    {
        $pemilik = Pengguna::factory()->create();
        $pengaju = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'uang_tambahan' => 100000,
            'status_pengajuan' => 'Disetujui',
        ]);

        $this->actingAs($pemilik)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee(route('transaksi.checkout', $pengajuan))
            ->assertSee('Pengaju akan melanjutkan checkout');

        $this->actingAs($pemilik)
            ->get(route('pengajuan.index'))
            ->assertOk()
            ->assertDontSee(route('transaksi.checkout', $pengajuan))
            ->assertSee('Pengaju akan melanjutkan checkout');

        $this->actingAs($pemilik)
            ->get(route('barang.show', $barangDiminta))
            ->assertOk()
            ->assertDontSee(route('transaksi.checkout', $pengajuan))
            ->assertSee('Pengaju akan melanjutkan checkout.');

        $this->actingAs($pemilik)
            ->get(route('transaksi.checkout', $pengajuan))
            ->assertNotFound();

        $this->actingAs($pemilik)
            ->post(route('transaksi.store', $pengajuan), [
                'alamat_pengiriman' => 'Jl. Merdeka No. 10, Bandung',
            ])
            ->assertNotFound();

        $this->assertDatabaseCount('transaksi', 0);
        $this->assertDatabaseCount('donasi', 0);
    }

    public function test_authenticated_user_can_open_pengajuan_and_chat_lists(): void
    {
        $pengaju = Pengguna::factory()->create();
        $pemilik = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Jaket Pengajuan',
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Tas Pengajuan',
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'status_pengajuan' => 'Menunggu',
        ]);

        $this->actingAs($pengaju)
            ->get(route('pengajuan.index'))
            ->assertOk()
            ->assertSee('Jaket Pengajuan')
            ->assertSee(route('pengajuan.chat.show', $pengajuan));

        $this->actingAs($pengaju)
            ->get(route('chat.index'))
            ->assertOk()
            ->assertSee('Jaket Pengajuan')
            ->assertSee('Tas Pengajuan');
    }

    public function test_guest_cannot_open_pengajuan_or_chat_lists(): void
    {
        $this->get(route('pengajuan.index'))->assertRedirect(route('login'));
        $this->get(route('chat.index'))->assertRedirect(route('login'));
    }

    public function test_unrelated_user_cannot_create_or_view_a_transaction(): void
    {
        $pemilik = Pengguna::factory()->create();
        $pengaju = Pengguna::factory()->create();
        $penggunaLain = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'status_pengajuan' => 'Disetujui',
        ]);

        $this->actingAs($penggunaLain)
            ->post(route('transaksi.store', $pengajuan), ['alamat_pengiriman' => 'Alamat tidak sah'])
            ->assertNotFound();

        $this->actingAs($penggunaLain)
            ->get(route('transaksi.checkout', $pengajuan))
            ->assertNotFound();

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_profile_can_be_updated(): void
    {
        $pengguna = Pengguna::factory()->create();

        $response = $this->actingAs($pengguna)->patch(route('profile.update'), [
            'nama' => 'Nama Baru',
            'email' => $pengguna->email,
            'no_hp' => '081234567890',
            'alamat' => 'Bandung',
            'kode_pos' => '40123',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $this->assertDatabaseHas('pengguna', [
            'id_pengguna' => $pengguna->id_pengguna,
            'nama' => 'Nama Baru',
            'no_hp' => '081234567890',
            'alamat' => 'Bandung',
            'kode_pos' => '40123',
        ]);
    }

    public function test_profile_page_displays_the_authenticated_users_details(): void
    {
        $pengguna = Pengguna::factory()->create([
            'nama' => 'Anggota ReWear',
        ]);

        $this->actingAs($pengguna)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Anggota ReWear')
            ->assertSee($pengguna->email);
    }

    public function test_dashboard_only_shows_the_authenticated_users_trade_requests(): void
    {
        $pemilik = Pengguna::factory()->create();
        $pengaju = Pengguna::factory()->create();
        $otherPengaju = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Barang Target',
        ]);
        $barangMilikPengaju = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangMilikPengajuLain = Barang::factory()->create([
            'id_pengguna' => $otherPengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);

        PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangMilikPengaju->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
        ]);
        PengajuanTukarTambah::create([
            'id_pengguna' => $otherPengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangMilikPengajuLain->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
        ]);

        $this->actingAs($pengaju)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee($barangDiminta->nama_barang)
            ->assertSee('Total Pengajuan')
            ->assertDontSee($barangMilikPengajuLain->nama_barang);
    }

    public function test_donation_page_shows_recorded_donation_totals(): void
    {
        $pengaju = Pengguna::factory()->create();
        $pemilik = Pengguna::factory()->create();
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
        ]);
        $barangDitawarkan = Barang::factory()->create([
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
            'alamat_pengiriman' => 'Jakarta',
            'uang_tambahan' => 0,
            'biaya_pengiriman' => 0,
            'biaya_proteksi' => 0,
            'persentase_donasi' => 5,
            'jumlah_donasi' => 25000,
            'total_bayar' => 25000,
            'status_transaksi' => 'Selesai',
            'tanggal_selesai' => now(),
        ]);
        Donasi::create([
            'id_transaksi' => $transaksi->id_transaksi,
            'jumlah_donasi' => 25000,
            'tanggal_donasi' => now(),
            'penerima' => 'Panti Asuhan',
            'bukti_donasi' => 'donasi/bukti.pdf',
            'status_donasi' => 'Terverifikasi',
        ]);

        $this->get(route('donation'))
            ->assertOk()
            ->assertSee('Panti Asuhan')
            ->assertSee('25.000');
    }
}
