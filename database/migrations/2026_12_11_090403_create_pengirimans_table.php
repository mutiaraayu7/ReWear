<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $transactionIdColumn = collect(Schema::getColumns('transaksi'))
            ->firstWhere('name', 'id_transaksi');

        if ($transactionIdColumn === null) {
            throw new RuntimeException('The transaksi.id_transaksi column is required.');
        }

        $transactionIdIsUnsigned = str_contains($transactionIdColumn['type'], 'unsigned');

        Schema::create('pengiriman', function (Blueprint $table) use ($transactionIdIsUnsigned): void {
            $table->increments('id_pengiriman');
            if ($transactionIdIsUnsigned) {
                $table->unsignedInteger('id_transaksi');
            } else {
                $table->integer('id_transaksi');
            }
            $table->string('arah_pengiriman', 30);
            $table->string('reference_id', 100)->unique();
            $table->string('biteship_order_id', 100)->nullable()->unique();
            $table->string('tracking_id', 100)->nullable();
            $table->string('waybill_id', 100)->nullable();
            $table->string('courier_company', 50);
            $table->string('courier_type', 50);
            $table->string('origin_collection_method', 20)->default('pickup');
            $table->unsignedInteger('berat_gram');
            $table->unsignedBigInteger('nilai_barang');
            $table->unsignedBigInteger('biaya_pengiriman');
            $table->unsignedBigInteger('harga_aktual')->nullable();
            $table->string('nama_barang', 150);
            $table->text('deskripsi_barang')->nullable();
            $table->string('origin_contact_name', 100);
            $table->string('origin_contact_phone', 30);
            $table->text('origin_address');
            $table->string('origin_postal_code', 10);
            $table->string('destination_contact_name', 100);
            $table->string('destination_contact_phone', 30);
            $table->text('destination_address');
            $table->string('destination_postal_code', 10);
            $table->string('status_pengiriman', 40)->default('Menunggu Pembayaran');
            $table->string('biteship_status', 50)->nullable();
            $table->timestamps();

            $table->foreign('id_transaksi')
                ->references('id_transaksi')
                ->on('transaksi')
                ->cascadeOnDelete();
            $table->index(['id_transaksi', 'arah_pengiriman']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengiriman');
    }
};
