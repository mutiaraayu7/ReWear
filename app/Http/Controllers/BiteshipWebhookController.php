<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class BiteshipWebhookController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $headerName = (string) config('services.biteship.webhook_header');
        $secret = config('services.biteship.webhook_secret');

        if (! is_string($secret) || $secret === '' || $headerName === '') {
            abort(503, 'Webhook Biteship belum dikonfigurasi.');
        }

        $receivedSecret = $request->header($headerName);

        if (! is_string($receivedSecret) || ! hash_equals($secret, $receivedSecret)) {
            abort(403, 'Tanda tangan webhook Biteship tidak valid.');
        }

        if (trim($request->getContent()) === '') {
            return response()->noContent();
        }

        $payload = $request->json()->all();
        $event = $payload['event'] ?? null;

        if (! in_array($event, ['order.status', 'order.price', 'order.waybill_id'], true)) {
            return response()->noContent();
        }

        $validator = Validator::make($payload, [
            'order_id' => ['required', 'string'],
            'status' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'courier_waybill_id' => ['nullable', 'string'],
            'courier_tracking_id' => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            abort(422, 'Payload webhook Biteship tidak valid.');
        }

        $data = $validator->validated();
        $pengiriman = Pengiriman::query()
            ->where('biteship_order_id', $data['order_id'])
            ->first();

        if ($pengiriman === null) {
            return response()->noContent();
        }

        $updates = array_filter([
            'tracking_id' => $data['courier_tracking_id'] ?? null,
            'waybill_id' => $data['courier_waybill_id'] ?? null,
        ], fn (?string $value): bool => $value !== null);

        if ($event === 'order.status' && isset($data['status'])) {
            $incomingStatus = strtolower($data['status']);
            $updates['biteship_status'] = $incomingStatus;

            if ($this->canAdvanceStatus($pengiriman->biteship_status, $incomingStatus)) {
                $updates['status_pengiriman'] = $this->mapStatus($incomingStatus);
            }
        } elseif ($event === 'order.price' && isset($data['price'])) {
            $updates['harga_aktual'] = (int) round((float) $data['price']);
        }

        $pengiriman->update($updates);

        return response()->noContent();
    }

    private function canAdvanceStatus(?string $current, string $incoming): bool
    {
        $rank = [
            'confirmed' => 1,
            'allocated' => 2,
            'picking_up' => 3,
            'picked' => 4,
            'dropping_off' => 5,
            'delivered' => 6,
        ];

        if (in_array($incoming, ['returned', 'rejected', 'cancelled', 'disposed'], true)) {
            return true;
        }

        return ($rank[$incoming] ?? 0) >= ($rank[$current ?? ''] ?? 0);
    }

    private function mapStatus(string $status): string
    {
        return match ($status) {
            'confirmed', 'allocated' => 'Dipesan',
            'picking_up' => 'Menunggu Kurir',
            'picked', 'dropping_off' => 'Dikirim',
            'delivered' => 'Terkirim',
            'returned', 'rejected', 'cancelled', 'disposed' => 'Bermasalah',
            default => 'Diproses',
        };
    }
}
