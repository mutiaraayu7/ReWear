<?php

namespace App\Services;

use App\Exceptions\ProviderIntegrationException;
use App\Models\Pengiriman;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class BiteshipService
{
    /**
     * @param  array{
     *     origin_postal_code: string,
     *     destination_postal_code: string,
     *     courier_value: int,
     *     courier_name: string,
     *     weight_gram: int,
     *     item_name: string,
     *     item_description: ?string
     * }  $shipment
     * @return array<int, array{
     *     key: string,
     *     company: string,
     *     type: string,
     *     collection_method: string,
     *     name: string,
     *     price: int,
     *     duration: string
     * }>
     */
    public function quoteRates(array $shipment): array
    {
        $payload = [
            'origin_postal_code' => (int) $shipment['origin_postal_code'],
            'destination_postal_code' => (int) $shipment['destination_postal_code'],
            'couriers' => config('services.biteship.couriers'),
            'items' => [[
                'name' => $shipment['item_name'],
                'description' => $shipment['item_description'] ?? '',
                'value' => $shipment['courier_value'],
                'quantity' => 1,
                'weight' => $shipment['weight_gram'],
            ]],
        ];

        $data = $this->post('/rates/couriers', $payload);
        $pricing = $data['pricing'] ?? null;

        if (! is_array($pricing)) {
            throw new ProviderIntegrationException('Biteship tidak mengembalikan daftar ongkir yang valid.');
        }

        $rates = [];

        foreach ($pricing as $rate) {
            if (! is_array($rate)) {
                continue;
            }

            $company = $rate['courier_code'] ?? $rate['courier_company'] ?? $rate['company'] ?? null;
            $type = $rate['courier_service_code'] ?? $rate['courier_type'] ?? $rate['type'] ?? null;
            $price = $rate['price'] ?? $rate['shipping_fee'] ?? null;

            if (! is_string($company) || ! is_string($type) || ! is_numeric($price) || (int) $price < 0) {
                continue;
            }

            $collectionMethods = $rate['available_collection_method'] ?? ['pickup'];

            if (is_string($collectionMethods)) {
                $collectionMethods = [$collectionMethods];
            }

            if (! is_array($collectionMethods) || ! in_array('pickup', $collectionMethods, true)) {
                continue;
            }

            $normalizedCompany = strtolower($company);
            $normalizedType = strtolower($type);
            $price = (int) $price;
            $duration = (string) ($rate['duration'] ?? $rate['shipment_duration_range'] ?? 'Tidak diketahui');
            $key = hash('sha256', $normalizedCompany.'|'.$normalizedType.'|'.$price.'|'.$duration.'|pickup');

            $rates[] = [
                'key' => $key,
                'company' => $normalizedCompany,
                'type' => $normalizedType,
                'collection_method' => 'pickup',
                'name' => (string) ($rate['courier_name'] ?? $rate['courier_service_name'] ?? strtoupper($company).' '.strtoupper($type)),
                'price' => $price,
                'duration' => $duration,
            ];
        }

        if ($rates === []) {
            throw new ProviderIntegrationException('Tidak ada layanan kurir pickup untuk rute dan berat paket ini.');
        }

        return $rates;
    }

    public function createOrder(Pengiriman $pengiriman): Pengiriman
    {
        if ($pengiriman->biteship_order_id !== null) {
            return $pengiriman;
        }

        $payload = [
            'reference_id' => $pengiriman->reference_id,
            'origin_contact_name' => $pengiriman->origin_contact_name,
            'origin_contact_phone' => $pengiriman->origin_contact_phone,
            'origin_address' => $pengiriman->origin_address,
            'origin_postal_code' => (int) $pengiriman->origin_postal_code,
            'origin_collection_method' => $pengiriman->origin_collection_method,
            'destination_contact_name' => $pengiriman->destination_contact_name,
            'destination_contact_phone' => $pengiriman->destination_contact_phone,
            'destination_address' => $pengiriman->destination_address,
            'destination_postal_code' => (int) $pengiriman->destination_postal_code,
            'courier_company' => $pengiriman->courier_company,
            'courier_type' => $pengiriman->courier_type,
            'delivery_type' => 'now',
            'order_note' => 'Transaksi ReWear #'.$pengiriman->id_transaksi,
            'items' => [[
                'name' => $pengiriman->nama_barang,
                'description' => $pengiriman->deskripsi_barang ?? '',
                'category' => 'fashion',
                'value' => $pengiriman->nilai_barang,
                'quantity' => 1,
                'weight' => $pengiriman->berat_gram,
            ]],
        ];

        try {
            $response = $this->request()->post($this->baseUrl().'/orders', $payload);
        } catch (ConnectionException $exception) {
            throw new ProviderIntegrationException(
                'Tidak dapat terhubung ke Biteship. Order perlu diperiksa sebelum dicoba ulang.',
                previous: $exception,
            );
        }

        $data = $response->json();

        if (! is_array($data)) {
            throw new ProviderIntegrationException('Biteship mengembalikan respons order yang tidak valid.');
        }

        if (! $response->successful()) {
            if ((int) ($data['code'] ?? 0) === 40002060 && is_array($data['details'] ?? null)) {
                $existingOrderId = $data['details']['order_id'] ?? null;

                if (is_string($existingOrderId) && $existingOrderId !== '') {
                    $pengiriman->update([
                        'biteship_order_id' => $existingOrderId,
                        'waybill_id' => $data['details']['waybill_id'] ?? null,
                        'status_pengiriman' => 'Dipesan',
                        'biteship_status' => 'confirmed',
                    ]);

                    return $pengiriman->refresh();
                }
            }

            throw new ProviderIntegrationException('Biteship gagal membuat order kurir.');
        }

        $orderId = $data['id'] ?? null;
        $courier = $data['courier'] ?? [];

        if (! is_string($orderId) || $orderId === '' || ! is_array($courier)) {
            throw new ProviderIntegrationException('Respons Biteship tidak berisi identitas order yang valid.');
        }

        $pengiriman->update([
            'biteship_order_id' => $orderId,
            'tracking_id' => $courier['tracking_id'] ?? null,
            'waybill_id' => $courier['waybill_id'] ?? null,
            'courier_company' => $courier['company'] ?? $pengiriman->courier_company,
            'courier_type' => $courier['type'] ?? $pengiriman->courier_type,
            'harga_aktual' => isset($data['price']) && is_numeric($data['price']) ? (int) $data['price'] : null,
            'status_pengiriman' => 'Dipesan',
            'biteship_status' => $data['status'] ?? 'confirmed',
        ]);

        return $pengiriman->refresh();
    }

    private function post(string $path, array $payload): array
    {
        try {
            $response = $this->request()->post($this->baseUrl().$path, $payload);
        } catch (ConnectionException $exception) {
            throw new ProviderIntegrationException(
                'Tidak dapat terhubung ke Biteship. Silakan coba lagi.',
                previous: $exception,
            );
        }

        $data = $response->json();

        if (! $response->successful() || ! is_array($data) || ($data['success'] ?? true) === false) {
            throw new ProviderIntegrationException('Biteship gagal menghitung ongkir. Periksa alamat dan konfigurasi kurir.');
        }

        return $data;
    }

    private function request(): PendingRequest
    {
        $apiKey = config('services.biteship.api_key');

        if (! is_string($apiKey) || $apiKey === '') {
            throw new ProviderIntegrationException('Kunci API Biteship belum diatur.');
        }

        return Http::acceptJson()
            ->asJson()
            ->withHeaders(['Authorization' => $apiKey])
            ->connectTimeout(3)
            ->timeout(12);
    }

    private function baseUrl(): string
    {
        return rtrim((string) config('services.biteship.base_url'), '/');
    }
}
