<?php

namespace App\Services;

use App\Exceptions\ProviderIntegrationException;
use App\Models\PembayaranTransaksi;
use App\Models\Pengguna;
use App\Models\Transaksi;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class MidtransService
{
    /**
     * @return array{token: string, redirect_url: string}
     */
    public function createSnap(PembayaranTransaksi $payment, Transaksi $transaksi, Pengguna $customer): array
    {
        $serverKey = config('services.midtrans.server_key');

        if (! is_string($serverKey) || $serverKey === '') {
            throw new ProviderIntegrationException('Kunci server Midtrans belum diatur.');
        }

        $grossAmount = (int) round((float) $transaksi->total_bayar);
        $itemDetails = $this->itemDetails($transaksi);
        $recipient = $transaksi->pengiriman()
            ->where('arah_pengiriman', 'barang_diminta')
            ->first();
        $customerDetails = [
            'first_name' => $customer->nama,
            'email' => $customer->email,
            'phone' => $recipient?->destination_contact_phone ?? $customer->no_hp,
        ];

        if ($recipient !== null) {
            $customerDetails['shipping_address'] = [
                'first_name' => $recipient->destination_contact_name,
                'phone' => $recipient->destination_contact_phone,
                'address' => $recipient->destination_address,
                'postal_code' => $recipient->destination_postal_code,
                'country_code' => 'IDN',
            ];
        }

        if (array_sum(array_column($itemDetails, 'price')) !== $grossAmount) {
            throw new ProviderIntegrationException('Rincian pembayaran tidak sesuai dengan total transaksi.');
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $payment->midtrans_order_id,
                'gross_amount' => $grossAmount,
            ],
            'credit_card' => ['secure' => true],
            'item_details' => $itemDetails,
            'customer_details' => $customerDetails,
            'callbacks' => [
                'finish' => route('transaksi.show', $transaksi),
            ],
        ];

        try {
            $response = Http::acceptJson()
                ->asJson()
                ->withBasicAuth($serverKey, '')
                ->connectTimeout(3)
                ->timeout(12)
                ->post($this->baseUrl().'/snap/v1/transactions', $payload);
        } catch (ConnectionException $exception) {
            throw new ProviderIntegrationException(
                'Tidak dapat terhubung ke Midtrans. Silakan coba lagi.',
                previous: $exception,
            );
        }

        $data = $response->json();

        if (! $response->successful() || ! is_array($data)) {
            throw new ProviderIntegrationException('Midtrans gagal membuat halaman pembayaran.');
        }

        $token = $data['token'] ?? null;
        $redirectUrl = $data['redirect_url'] ?? null;

        if (! is_string($token) || $token === '' || ! is_string($redirectUrl) || $redirectUrl === '') {
            throw new ProviderIntegrationException('Respons Midtrans tidak berisi halaman pembayaran yang valid.');
        }

        return [
            'token' => $token,
            'redirect_url' => $redirectUrl,
        ];
    }

    public function hasValidSignature(array $notification): bool
    {
        $serverKey = config('services.midtrans.server_key');

        if (! is_string($serverKey) || $serverKey === '') {
            return false;
        }

        foreach (['order_id', 'status_code', 'gross_amount', 'signature_key'] as $field) {
            if (! isset($notification[$field]) || ! is_string($notification[$field])) {
                return false;
            }
        }

        $expectedSignature = hash(
            'sha512',
            $notification['order_id'].$notification['status_code'].$notification['gross_amount'].$serverKey,
        );

        return hash_equals($expectedSignature, $notification['signature_key']);
    }

    private function baseUrl(): string
    {
        return config('services.midtrans.is_production')
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';
    }

    /**
     * @return array<int, array{id: string, price: int, quantity: int, name: string}>
     */
    private function itemDetails(Transaksi $transaksi): array
    {
        $lines = [
            ['uang-tambahan', 'Uang tambahan', (int) round((float) $transaksi->uang_tambahan)],
            ['pengiriman', 'Pengiriman dua arah', (int) round((float) $transaksi->biaya_pengiriman)],
            ['proteksi', 'Biaya proteksi', (int) round((float) $transaksi->biaya_proteksi)],
            ['donasi', 'Donasi ReWear', (int) round((float) $transaksi->jumlah_donasi)],
        ];

        return collect($lines)
            ->filter(fn (array $line): bool => $line[2] > 0)
            ->map(fn (array $line): array => [
                'id' => $line[0],
                'price' => $line[2],
                'quantity' => 1,
                'name' => $line[1],
            ])
            ->values()
            ->all();
    }
}
