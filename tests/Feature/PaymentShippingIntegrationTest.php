<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\PengajuanTukarTambah;
use App\Models\Pengguna;
use App\Models\Pengiriman;
use App\Models\Transaksi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentShippingIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_quotes_both_shipments_and_creates_midtrans_payment_with_the_exact_total(): void
    {
        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test',
            'services.midtrans.is_production' => false,
            'services.biteship.api_key' => 'biteship_test',
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'api.biteship.com/v1/rates/couriers' => Http::sequence()
                ->push(['success' => true, 'pricing' => [$this->rate(10000)]])
                ->push(['success' => true, 'pricing' => [$this->rate(14000)]]),
            'app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-test-token',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-test-token',
            ], 201),
        ]);

        ['pengaju' => $pengaju, 'pengajuan' => $pengajuan] = $this->approvedTrade();
        $transaksi = $this->checkout($pengaju, $pengajuan);

        $this->assertDatabaseHas('transaksi', [
            'id_transaksi' => $transaksi->id_transaksi,
            'biaya_pengiriman' => 24000,
            'jumlah_donasi' => 6450,
            'total_bayar' => 135450,
            'status_pembayaran' => 'Menunggu Pembayaran',
        ]);
        $this->assertDatabaseCount('pengiriman', 2);
        $this->assertDatabaseHas('pengiriman', [
            'id_transaksi' => $transaksi->id_transaksi,
            'arah_pengiriman' => 'barang_diminta',
            'berat_gram' => 1200,
            'biaya_pengiriman' => 10000,
            'origin_postal_code' => '40111',
            'destination_postal_code' => '40112',
        ]);
        $this->assertDatabaseHas('pengiriman', [
            'id_transaksi' => $transaksi->id_transaksi,
            'arah_pengiriman' => 'barang_ditawarkan',
            'berat_gram' => 800,
            'biaya_pengiriman' => 14000,
            'origin_postal_code' => '40112',
            'destination_postal_code' => '40111',
        ]);
        $this->assertDatabaseHas('barang', [
            'nama_barang' => 'Jaket Diminta',
            'status_barang' => 'Dalam Transaksi',
        ]);
        $this->assertDatabaseHas('barang', [
            'nama_barang' => 'Baju Ditawarkan',
            'status_barang' => 'Dalam Transaksi',
        ]);

        $this->actingAs($pengaju)
            ->delete(route('barang.destroy', $transaksi->pengajuan->barangDitawarkan))
            ->assertNotFound();

        $admin = Pengguna::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)
            ->delete(route('admin.barang.destroy', $transaksi->pengajuan->barangDitawarkan))
            ->assertUnprocessable();

        $this->assertDatabaseHas('barang', [
            'nama_barang' => 'Baju Ditawarkan',
            'status_barang' => 'Dalam Transaksi',
        ]);

        Http::assertSent(fn (ClientRequest $request): bool => str_ends_with($request->url(), '/snap/v1/transactions')
                && $request->data()['transaction_details']['gross_amount'] === 135450
                && array_sum(array_column($request->data()['item_details'], 'price')) === 135450
        );
    }

    public function test_midtrans_webhook_requires_a_valid_signature_and_creates_biteship_orders_idempotently(): void
    {
        config([
            'services.midtrans.server_key' => 'SB-Mid-server-test',
            'services.midtrans.is_production' => false,
            'services.biteship.api_key' => 'biteship_test',
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'api.biteship.com/v1/rates/couriers' => Http::sequence()
                ->push(['success' => true, 'pricing' => [$this->rate(10000)]])
                ->push(['success' => true, 'pricing' => [$this->rate(14000)]]),
            'app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-test-token',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-test-token',
            ], 201),
            'api.biteship.com/v1/orders' => Http::sequence()
                ->push($this->createdOrder('bite-order-one', 'waybill-one'))
                ->push($this->createdOrder('bite-order-two', 'waybill-two')),
        ]);

        ['pengaju' => $pengaju, 'pengajuan' => $pengajuan] = $this->approvedTrade();
        $transaksi = $this->checkout($pengaju, $pengajuan);
        $payment = $transaksi->pembayaran()->firstOrFail();
        $notification = $this->midtransNotification($payment->midtrans_order_id);

        $this->postJson(route('webhooks.midtrans'), array_merge($notification, [
            'signature_key' => 'invalid',
        ]))->assertForbidden();

        $wrongAmount = $notification;
        $wrongAmount['gross_amount'] = '1.00';
        $wrongAmount['signature_key'] = hash(
            'sha512',
            $wrongAmount['order_id'].$wrongAmount['status_code'].$wrongAmount['gross_amount'].'SB-Mid-server-test',
        );
        $this->postJson(route('webhooks.midtrans'), $wrongAmount)->assertForbidden();

        $fraudDenied = array_merge($notification, [
            'transaction_status' => 'capture',
            'fraud_status' => 'deny',
        ]);
        $this->postJson(route('webhooks.midtrans'), $fraudDenied)
            ->assertOk()
            ->assertJsonPath('status', 'Gagal');

        $this->assertDatabaseHas('transaksi', [
            'id_transaksi' => $transaksi->id_transaksi,
            'status_pembayaran' => 'Gagal',
        ]);
        $this->assertDatabaseHas('pengiriman', [
            'id_transaksi' => $transaksi->id_transaksi,
            'biteship_order_id' => null,
        ]);

        $this->postJson(route('webhooks.midtrans'), $notification)
            ->assertOk()
            ->assertJsonPath('status', 'Dibayar');

        $this->postJson(route('webhooks.midtrans'), $notification)
            ->assertOk()
            ->assertJsonPath('status', 'Dibayar');

        $this->assertDatabaseHas('transaksi', [
            'id_transaksi' => $transaksi->id_transaksi,
            'status_pembayaran' => 'Dibayar',
        ]);
        $this->assertDatabaseHas('pembayaran_transaksi', [
            'id_pembayaran' => $payment->id_pembayaran,
            'status_pembayaran' => 'Dibayar',
            'midtrans_transaction_id' => 'midtrans-test-transaction',
        ]);
        $this->assertDatabaseHas('pengiriman', [
            'id_transaksi' => $transaksi->id_transaksi,
            'biteship_order_id' => 'bite-order-one',
            'waybill_id' => 'waybill-one',
            'status_pengiriman' => 'Dipesan',
        ]);
        $this->assertDatabaseHas('pengiriman', [
            'id_transaksi' => $transaksi->id_transaksi,
            'biteship_order_id' => 'bite-order-two',
            'waybill_id' => 'waybill-two',
            'status_pengiriman' => 'Dipesan',
        ]);

        Http::assertSentCount(5);
    }

    public function test_biteship_webhook_checks_its_secret_and_does_not_regress_delivery_status(): void
    {
        config([
            'services.biteship.webhook_secret' => 'rewear-webhook-secret',
            'services.biteship.webhook_header' => 'X-ReWear-Webhook-Key',
        ]);
        $transaksi = $this->createTransaction();
        $pengiriman = Pengiriman::create($this->shipmentAttributes($transaksi, [
            'biteship_order_id' => 'bite-order-test',
        ]));

        $payload = [
            'event' => 'order.status',
            'order_id' => 'bite-order-test',
            'status' => 'delivered',
            'courier_waybill_id' => 'waybill-test',
            'courier_tracking_id' => 'tracking-test',
        ];

        $this->postJson(route('webhooks.biteship'), $payload, [
            'X-ReWear-Webhook-Key' => 'wrong-secret',
        ])->assertForbidden();

        $this->postJson(route('webhooks.biteship'), $payload, [
            'X-ReWear-Webhook-Key' => 'rewear-webhook-secret',
        ])->assertNoContent();

        $this->assertDatabaseHas('pengiriman', [
            'id_pengiriman' => $pengiriman->id_pengiriman,
            'status_pengiriman' => 'Terkirim',
            'biteship_status' => 'delivered',
            'waybill_id' => 'waybill-test',
            'tracking_id' => 'tracking-test',
        ]);

        $this->postJson(route('webhooks.biteship'), array_merge($payload, [
            'status' => 'picked',
        ]), [
            'X-ReWear-Webhook-Key' => 'rewear-webhook-secret',
        ])->assertNoContent();

        $this->assertDatabaseHas('pengiriman', [
            'id_pengiriman' => $pengiriman->id_pengiriman,
            'status_pengiriman' => 'Terkirim',
        ]);
    }

    public function test_quote_requires_the_requested_item_owner_to_complete_shipping_profile(): void
    {
        Http::preventStrayRequests();
        ['pengaju' => $pengaju, 'pengajuan' => $pengajuan] = $this->approvedTrade(false);

        $this->actingAs($pengaju)
            ->post(route('transaksi.quote', $pengajuan), [
                'alamat_pengiriman' => 'Jl. Merdeka No. 10, Bandung',
                'no_hp_pengiriman' => '081234567890',
                'kode_pos_pengiriman' => '40112',
                'berat_barang_diminta' => 1200,
                'berat_barang_ditawarkan' => 800,
            ])
            ->assertSessionHasErrors('pengiriman');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_admin_cannot_complete_unpaid_or_undelivered_transactions_or_cancel_a_paid_trade(): void
    {
        $admin = Pengguna::factory()->create(['role' => 'admin']);
        $transaksi = $this->createTransaction();
        $transaksi->update(['status_pembayaran' => 'Belum Dibayar']);

        $this->actingAs($admin)
            ->patch(route('admin.transaksi.status', $transaksi), ['status' => 'Selesai'])
            ->assertUnprocessable();

        $transaksi->update(['status_pembayaran' => 'Dibayar']);

        $this->actingAs($admin)
            ->patch(route('admin.transaksi.status', $transaksi), ['status' => 'Selesai'])
            ->assertUnprocessable();

        $this->actingAs($admin)
            ->patch(route('admin.transaksi.status', $transaksi), ['status' => 'Dibatalkan'])
            ->assertUnprocessable();

        $this->assertDatabaseHas('transaksi', [
            'id_transaksi' => $transaksi->id_transaksi,
            'status_transaksi' => 'Diproses',
            'status_pembayaran' => 'Dibayar',
        ]);
    }

    public function test_admin_cannot_reopen_a_cancelled_trade_when_one_item_is_no_longer_available(): void
    {
        $admin = Pengguna::factory()->create(['role' => 'admin']);
        $transaksi = $this->createTransaction();
        $transaksi->update([
            'status_transaksi' => 'Dibatalkan',
            'status_pembayaran' => 'Gagal',
        ]);
        $transaksi->pengajuan->barangDiminta->update(['status_barang' => 'Tersedia']);
        $transaksi->pengajuan->barangDitawarkan->update(['status_barang' => 'Dalam Transaksi']);

        $this->actingAs($admin)
            ->patch(route('admin.transaksi.status', $transaksi), ['status' => 'Diproses'])
            ->assertUnprocessable();

        $this->assertDatabaseHas('transaksi', [
            'id_transaksi' => $transaksi->id_transaksi,
            'status_transaksi' => 'Dibatalkan',
        ]);
        $this->assertDatabaseHas('barang', [
            'id_barang' => $transaksi->pengajuan->barangDitawarkan->id_barang,
            'status_barang' => 'Dalam Transaksi',
        ]);
    }

    public function test_admin_cannot_reopen_a_paid_cancelled_trade_or_cancel_a_completed_trade(): void
    {
        $admin = Pengguna::factory()->create(['role' => 'admin']);
        $cancelledTrade = $this->createTransaction();
        $cancelledTrade->update([
            'status_transaksi' => 'Dibatalkan',
            'status_pembayaran' => 'Dibayar',
        ]);
        $completedTrade = $this->createTransaction();
        $completedTrade->update([
            'status_transaksi' => 'Selesai',
            'status_pembayaran' => 'Historis',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.transaksi.status', $cancelledTrade), ['status' => 'Diproses'])
            ->assertUnprocessable();

        $this->actingAs($admin)
            ->patch(route('admin.transaksi.status', $completedTrade), ['status' => 'Dibatalkan'])
            ->assertUnprocessable();

        $this->assertDatabaseHas('transaksi', [
            'id_transaksi' => $cancelledTrade->id_transaksi,
            'status_transaksi' => 'Dibatalkan',
            'status_pembayaran' => 'Dibayar',
        ]);
        $this->assertDatabaseHas('transaksi', [
            'id_transaksi' => $completedTrade->id_transaksi,
            'status_transaksi' => 'Selesai',
        ]);
    }

    public function test_requested_item_owner_cannot_start_the_applicant_payment(): void
    {
        Http::preventStrayRequests();
        $transaksi = $this->createTransaction();
        $transaksi->update(['status_pembayaran' => 'Belum Dibayar']);
        $pemilik = $transaksi->pengajuan->barangDiminta->pengguna;

        $this->actingAs($pemilik)
            ->post(route('transaksi.payment', $transaksi))
            ->assertNotFound();

        $this->assertDatabaseCount('pembayaran_transaksi', 0);
    }

    /**
     * @return array{pengaju: Pengguna, pengajuan: PengajuanTukarTambah}
     */
    private function approvedTrade(bool $completeOwnerProfile = true): array
    {
        $pemilik = Pengguna::factory()->create([
            'no_hp' => $completeOwnerProfile ? '081111111111' : null,
            'alamat' => $completeOwnerProfile ? 'Jl. Pemilik No. 1, Bandung' : null,
            'kode_pos' => $completeOwnerProfile ? '40111' : null,
        ]);
        $pengaju = Pengguna::factory()->create([
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Pengaju No. 1, Bandung',
            'kode_pos' => '40112',
        ]);
        $kategori = Kategori::factory()->create();
        $barangDiminta = Barang::factory()->create([
            'id_pengguna' => $pemilik->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Jaket Diminta',
            'nilai_barang' => 25000,
        ]);
        $barangDitawarkan = Barang::factory()->create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_kategori' => $kategori->id_kategori,
            'nama_barang' => 'Baju Ditawarkan',
            'nilai_barang' => 15000,
        ]);
        $pengajuan = PengajuanTukarTambah::create([
            'id_pengguna' => $pengaju->id_pengguna,
            'id_barang_ditawarkan' => $barangDitawarkan->id_barang,
            'id_barang_diminta' => $barangDiminta->id_barang,
            'uang_tambahan' => 100000,
            'status_pengajuan' => 'Disetujui',
        ]);

        return [
            'pengaju' => $pengaju,
            'pengajuan' => $pengajuan,
        ];
    }

    private function checkout(Pengguna $pengaju, PengajuanTukarTambah $pengajuan): Transaksi
    {
        $this->actingAs($pengaju)
            ->post(route('transaksi.quote', $pengajuan), [
                'alamat_pengiriman' => 'Jl. Merdeka No. 10, Bandung',
                'no_hp_pengiriman' => '081234567890',
                'kode_pos_pengiriman' => '40112',
                'berat_barang_diminta' => 1200,
                'berat_barang_ditawarkan' => 800,
            ])
            ->assertRedirect(route('transaksi.checkout', $pengajuan));

        $this->actingAs($pengaju)
            ->post(route('transaksi.store', $pengajuan), [
                'kurir_barang_diminta' => $this->rateKey(10000),
                'kurir_barang_ditawarkan' => $this->rateKey(14000),
            ])
            ->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-test-token');

        return Transaksi::query()->with(['pembayaran', 'pengiriman'])->firstOrFail();
    }

    private function createTransaction(): Transaksi
    {
        ['pengaju' => $pengaju, 'pengajuan' => $pengajuan] = $this->approvedTrade();

        return Transaksi::create([
            'id_pengajuan' => $pengajuan->id_pengajuan,
            'alamat_pengiriman' => 'Jl. Merdeka No. 10, Bandung',
            'uang_tambahan' => 100000,
            'biaya_pengiriman' => 24000,
            'biaya_proteksi' => 5000,
            'persentase_donasi' => 5,
            'jumlah_donasi' => 6450,
            'total_bayar' => 135450,
            'status_transaksi' => 'Diproses',
            'status_pembayaran' => 'Dibayar',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function shipmentAttributes(Transaksi $transaksi, array $overrides = []): array
    {
        return array_merge([
            'id_transaksi' => $transaksi->id_transaksi,
            'arah_pengiriman' => 'barang_diminta',
            'reference_id' => 'RW-'.$transaksi->id_transaksi.'-barang_diminta',
            'courier_company' => 'jne',
            'courier_type' => 'reg',
            'origin_collection_method' => 'pickup',
            'berat_gram' => 1200,
            'nilai_barang' => 25000,
            'biaya_pengiriman' => 10000,
            'nama_barang' => 'Jaket Diminta',
            'origin_contact_name' => 'Pemilik',
            'origin_contact_phone' => '081111111111',
            'origin_address' => 'Jl. Pemilik No. 1, Bandung',
            'origin_postal_code' => '40111',
            'destination_contact_name' => 'Pengaju',
            'destination_contact_phone' => '081234567890',
            'destination_address' => 'Jl. Pengaju No. 1, Bandung',
            'destination_postal_code' => '40112',
            'status_pengiriman' => 'Dipesan',
            'biteship_status' => 'confirmed',
        ], $overrides);
    }

    /**
     * @return array<string, mixed>
     */
    private function rate(int $price): array
    {
        return [
            'courier_code' => 'jne',
            'courier_service_code' => 'reg',
            'courier_name' => 'JNE Regular',
            'price' => $price,
            'duration' => '2-3 days',
            'available_collection_method' => ['pickup'],
        ];
    }

    private function rateKey(int $price): string
    {
        return hash('sha256', 'jne|reg|'.$price.'|2-3 days|pickup');
    }

    /**
     * @return array<string, mixed>
     */
    private function createdOrder(string $orderId, string $waybillId): array
    {
        return [
            'success' => true,
            'id' => $orderId,
            'courier' => [
                'tracking_id' => 'tracking-'.$orderId,
                'waybill_id' => $waybillId,
                'company' => 'jne',
                'type' => 'reg',
            ],
            'price' => 10000,
            'status' => 'confirmed',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function midtransNotification(string $orderId): array
    {
        $grossAmount = '135450.00';
        $statusCode = '200';

        return [
            'order_id' => $orderId,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => hash('sha512', $orderId.$statusCode.$grossAmount.'SB-Mid-server-test'),
            'transaction_status' => 'settlement',
            'transaction_id' => 'midtrans-test-transaction',
            'payment_type' => 'bank_transfer',
            'currency' => 'IDR',
        ];
    }
}
