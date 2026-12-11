<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Pengaduan;
use App\Models\Pengguna;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PengaduanTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_help_but_must_sign_in_to_submit_a_complaint(): void
    {
        $this->get(route('help'))
            ->assertOk()
            ->assertSee('Kirim Pengaduan');

        $this->post(route('pengaduan.store'), [])
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_submit_and_only_sees_their_own_complaints(): void
    {
        $pengguna = Pengguna::factory()->create();
        $penggunaLain = Pengguna::factory()->create();
        Pengaduan::factory()->create([
            'id_pengguna' => $penggunaLain->id_pengguna,
            'judul' => 'Pengaduan rahasia pengguna lain',
        ]);

        $this->actingAs($pengguna)
            ->post(route('pengaduan.store'), [
                'id_pengguna' => $penggunaLain->id_pengguna,
                'kategori' => 'Barang Tidak Sesuai',
                'judul' => 'Barang berbeda dari deskripsi',
                'deskripsi' => 'Kondisi barang tidak sesuai dengan yang tertera.',
                'status_pengaduan' => 'Selesai',
            ])
            ->assertRedirect(route('help'))
            ->assertSessionHas('success', 'Pengaduan berhasil dikirim dan tersimpan.');

        $this->assertDatabaseHas('pengaduan', [
            'id_pengguna' => $pengguna->id_pengguna,
            'kategori' => 'Barang Tidak Sesuai',
            'judul' => 'Barang berbeda dari deskripsi',
            'status_pengaduan' => 'Menunggu',
        ]);

        $this->get(route('help'))
            ->assertOk()
            ->assertSee('Barang berbeda dari deskripsi')
            ->assertDontSee('Pengaduan rahasia pengguna lain');
    }

    public function test_invalid_complaint_category_is_rejected_with_a_clear_message(): void
    {
        $pengguna = Pengguna::factory()->create();

        $this->actingAs($pengguna)
            ->from(route('help'))
            ->post(route('pengaduan.store'), [
                'kategori' => 'Akses Admin',
                'judul' => 'Laporan tidak valid',
                'deskripsi' => 'Kategori ini tidak tersedia.',
            ])
            ->assertRedirect(route('help'))
            ->assertSessionHasErrors([
                'kategori' => 'Kategori pengaduan tidak valid.',
            ]);

        $this->assertDatabaseCount('pengaduan', 0);
    }

    public function test_admin_can_update_complaint_status(): void
    {
        $admin = Pengguna::factory()->create(['role' => 'admin']);
        $pengaduan = Pengaduan::factory()->create([
            'judul' => 'Status harus ditindaklanjuti',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.pengaduan.status', $pengaduan), [
                'status_pengaduan' => 'Diproses',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Status pengaduan berhasil diperbarui.');

        $this->assertDatabaseHas('pengaduan', [
            'id_pengaduan' => $pengaduan->id_pengaduan,
            'status_pengaduan' => 'Diproses',
        ]);

        $this->get(route('admin.pengaduan'))
            ->assertOk()
            ->assertSee('Status harus ditindaklanjuti')
            ->assertSee('Diproses');
    }

    public function test_admin_cannot_assign_an_unknown_complaint_status(): void
    {
        $admin = Pengguna::factory()->create(['role' => 'admin']);
        $pengaduan = Pengaduan::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.pengaduan'))
            ->patch(route('admin.pengaduan.status', $pengaduan), [
                'status_pengaduan' => 'Dibatalkan',
            ])
            ->assertRedirect(route('admin.pengaduan'))
            ->assertSessionHasErrors('status_pengaduan');

        $this->assertDatabaseHas('pengaduan', [
            'id_pengaduan' => $pengaduan->id_pengaduan,
            'status_pengaduan' => 'Menunggu',
        ]);
    }

    public function test_admin_dashboard_counts_complaints(): void
    {
        $admin = Pengguna::factory()->create(['role' => 'admin']);
        Pengaduan::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('>1</h2><p>Laporan yang masuk</p>', false);
    }

    public function test_non_admin_cannot_change_complaint_status(): void
    {
        $pengguna = Pengguna::factory()->create();
        $pengaduan = Pengaduan::factory()->create();

        $this->actingAs($pengguna)
            ->patch(route('admin.pengaduan.status', $pengaduan), [
                'status_pengaduan' => 'Selesai',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('pengaduan', [
            'id_pengaduan' => $pengaduan->id_pengaduan,
            'status_pengaduan' => 'Menunggu',
        ]);
    }

    public function test_direct_item_chat_requires_an_existing_item(): void
    {
        $pengguna = Pengguna::factory()->create();

        $this->expectException(QueryException::class);

        DB::table('chat')->insert([
            'id_pengajuan' => null,
            'id_barang' => 999999,
            'id_pengguna_pemulai' => $pengguna->id_pengguna,
        ]);
    }

    public function test_direct_item_chat_requires_an_existing_initiating_user(): void
    {
        $barang = Barang::factory()->create();

        $this->expectException(QueryException::class);

        DB::table('chat')->insert([
            'id_pengajuan' => null,
            'id_barang' => $barang->id_barang,
            'id_pengguna_pemulai' => 999999,
        ]);
    }
}
