<?php

namespace App\Http\Controllers;

use App\Exceptions\ProviderIntegrationException;
use App\Models\PembayaranTransaksi;
use App\Models\Pengiriman;
use App\Models\Transaksi;
use App\Services\BiteshipService;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class MidtransWebhookController extends Controller
{
    public function __construct(
        private MidtransService $midtrans,
        private BiteshipService $biteship,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_id' => ['required', 'string'],
            'status_code' => ['required', 'string'],
            'gross_amount' => ['required', 'string', 'regex:/^\d+(?:\.\d{1,2})?$/'],
            'signature_key' => ['required', 'string'],
            'transaction_status' => ['required', 'string'],
            'transaction_id' => ['nullable', 'string'],
            'payment_type' => ['nullable', 'string'],
            'fraud_status' => ['nullable', 'string'],
            'currency' => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Notifikasi pembayaran tidak valid.'], 422);
        }

        $notification = $validator->validated();

        if (! $this->midtrans->hasValidSignature($notification)) {
            return response()->json(['message' => 'Tanda tangan notifikasi tidak valid.'], 403);
        }

        $payment = PembayaranTransaksi::query()
            ->with('transaksi')
            ->where('midtrans_order_id', $notification['order_id'])
            ->first();

        if ($payment === null || $payment->transaksi === null) {
            return response()->json(['message' => 'Order tidak ditemukan.'], 202);
        }

        $amount = number_format((float) $notification['gross_amount'], 2, '.', '');
        $expectedAmount = number_format((float) $payment->transaksi->total_bayar, 2, '.', '');

        if (
            ($notification['currency'] ?? 'IDR') !== 'IDR'
            || $amount !== $expectedAmount
        ) {
            return response()->json(['message' => 'Jumlah pembayaran tidak sesuai.'], 403);
        }

        $result = DB::transaction(function () use ($notification, $payment): array {
            $lockedPayment = PembayaranTransaksi::query()
                ->lockForUpdate()
                ->findOrFail($payment->id_pembayaran);
            $transaksi = Transaksi::query()
                ->lockForUpdate()
                ->findOrFail($lockedPayment->id_transaksi);
            $providerStatus = $notification['transaction_status'];
            $wasPaid = $transaksi->status_pembayaran === 'Dibayar';
            $wasCancelled = $transaksi->status_transaksi === 'Dibatalkan';
            $isPaid = in_array($providerStatus, ['settlement', 'capture'], true)
                && (! isset($notification['fraud_status']) || $notification['fraud_status'] === 'accept');

            if ($isPaid) {
                $lockedPayment->update([
                    'status_pembayaran' => 'Dibayar',
                    'midtrans_status' => $providerStatus,
                    'midtrans_transaction_id' => $notification['transaction_id'] ?? null,
                    'payment_type' => $notification['payment_type'] ?? null,
                    'dibayar_pada' => $lockedPayment->dibayar_pada ?? now(),
                ]);
                $transaksi->update(['status_pembayaran' => 'Dibayar']);

                return [
                    'paid_now' => ! $wasPaid && ! $wasCancelled,
                    'payment_status' => 'Dibayar',
                    'cancelled_payment' => $wasCancelled && ! $wasPaid,
                ];
            }

            if ($wasPaid) {
                return ['paid_now' => false, 'payment_status' => 'Dibayar', 'cancelled_payment' => false];
            }

            $mappedStatus = ($notification['fraud_status'] ?? null) === 'deny'
                ? 'Gagal'
                : match ($providerStatus) {
                    'pending' => 'Menunggu Pembayaran',
                    'expire' => 'Kadaluarsa',
                    'deny', 'cancel', 'failure' => 'Gagal',
                    default => $lockedPayment->status_pembayaran,
                };

            $lockedPayment->update([
                'status_pembayaran' => $mappedStatus,
                'midtrans_status' => $providerStatus,
                'midtrans_transaction_id' => $notification['transaction_id'] ?? null,
                'payment_type' => $notification['payment_type'] ?? null,
            ]);
            $transaksi->update(['status_pembayaran' => $mappedStatus]);

            return ['paid_now' => false, 'payment_status' => $mappedStatus, 'cancelled_payment' => false];
        });

        if ($result['cancelled_payment']) {
            Log::critical('Midtrans confirmed payment for a cancelled transaction; manual refund is required.', [
                'transaksi_id' => $payment->id_transaksi,
                'payment_id' => $payment->id_pembayaran,
            ]);
        }

        if ($result['paid_now']) {
            $shipments = Pengiriman::query()
                ->where('id_transaksi', $payment->id_transaksi)
                ->whereNull('biteship_order_id')
                ->get();

            foreach ($shipments as $shipment) {
                try {
                    $this->biteship->createOrder($shipment);
                } catch (ProviderIntegrationException $exception) {
                    $shipment->update(['status_pengiriman' => 'Perlu Tindakan']);
                    Log::error('Biteship order creation failed after payment.', [
                        'transaksi_id' => $payment->id_transaksi,
                        'pengiriman_id' => $shipment->id_pengiriman,
                        'reason' => $exception->getMessage(),
                    ]);
                }
            }
        }

        return response()->json([
            'message' => 'Notifikasi pembayaran diterima.',
            'status' => $result['payment_status'],
        ]);
    }
}
