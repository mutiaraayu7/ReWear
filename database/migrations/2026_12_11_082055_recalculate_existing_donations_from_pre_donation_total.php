<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const PERCENTAGE_DONASI = 5;

    /**
     * Recalculate existing internal transaction amounts using the current donation rule.
     */
    public function up(): void
    {
        $this->recalculateDonations(includeFees: true);
    }

    /**
     * Restore the previous rule, which based donations on additional cash only.
     */
    public function down(): void
    {
        $this->recalculateDonations(includeFees: false);
    }

    private function recalculateDonations(bool $includeFees): void
    {
        DB::table('transaksi')
            ->orderBy('id_transaksi')
            ->chunkById(100, function ($transaksiList) use ($includeFees): void {
                foreach ($transaksiList as $transaksi) {
                    $basisDonasi = (float) $transaksi->uang_tambahan;

                    if ($includeFees) {
                        $basisDonasi += (float) $transaksi->biaya_pengiriman
                            + (float) $transaksi->biaya_proteksi;
                    }

                    $jumlahDonasi = round($basisDonasi * (self::PERCENTAGE_DONASI / 100), 2);
                    $totalBayar = (float) $transaksi->uang_tambahan
                        + (float) $transaksi->biaya_pengiriman
                        + (float) $transaksi->biaya_proteksi
                        + $jumlahDonasi;

                    DB::table('transaksi')
                        ->where('id_transaksi', $transaksi->id_transaksi)
                        ->update([
                            'persentase_donasi' => self::PERCENTAGE_DONASI,
                            'jumlah_donasi' => $jumlahDonasi,
                            'total_bayar' => $totalBayar,
                        ]);

                    DB::table('donasi')
                        ->where('id_transaksi', $transaksi->id_transaksi)
                        ->update([
                            'persentase_donasi' => self::PERCENTAGE_DONASI,
                            'jumlah_donasi' => $jumlahDonasi,
                        ]);
                }
            }, 'id_transaksi');
    }
};
