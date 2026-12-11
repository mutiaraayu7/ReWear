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
        if (! Schema::hasColumn('transaksi', 'status_pembayaran')) {
            Schema::table('transaksi', function (Blueprint $table): void {
                $table->string('status_pembayaran', 30)->default('Historis')->after('status_transaksi');
            });
        }

        $transactionIdColumn = collect(Schema::getColumns('transaksi'))
            ->firstWhere('name', 'id_transaksi');

        if ($transactionIdColumn === null) {
            throw new RuntimeException('The transaksi.id_transaksi column is required.');
        }

        $transactionIdIsUnsigned = str_contains($transactionIdColumn['type'], 'unsigned');

        Schema::create('pembayaran_transaksi', function (Blueprint $table) use ($transactionIdIsUnsigned): void {
            $table->increments('id_pembayaran');
            if ($transactionIdIsUnsigned) {
                $table->unsignedInteger('id_transaksi');
            } else {
                $table->integer('id_transaksi');
            }
            $table->string('midtrans_order_id', 60)->unique();
            $table->text('snap_token')->nullable();
            $table->text('redirect_url')->nullable();
            $table->string('midtrans_transaction_id', 100)->nullable();
            $table->string('payment_type', 50)->nullable();
            $table->string('status_pembayaran', 30)->default('Belum Dibayar');
            $table->string('midtrans_status', 40)->nullable();
            $table->timestamp('dibayar_pada')->nullable();
            $table->timestamps();

            $table->foreign('id_transaksi')
                ->references('id_transaksi')
                ->on('transaksi')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_transaksi');

        Schema::table('transaksi', function (Blueprint $table): void {
            $table->dropColumn('status_pembayaran');
        });
    }
};
