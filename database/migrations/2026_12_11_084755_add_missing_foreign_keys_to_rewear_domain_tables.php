<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @var array<int, array{string, string, string, string, string}>
     */
    private array $foreignKeys = [
        ['barang', 'id_pengguna', 'pengguna', 'id_pengguna', 'barang_pengguna_foreign'],
        ['barang', 'id_kategori', 'kategori', 'id_kategori', 'barang_kategori_foreign'],
        ['pengajuan_tukar_tambah', 'id_pengguna', 'pengguna', 'id_pengguna', 'pengajuan_pengguna_foreign'],
        ['pengajuan_tukar_tambah', 'id_barang_ditawarkan', 'barang', 'id_barang', 'pengajuan_barang_ditawarkan_foreign'],
        ['pengajuan_tukar_tambah', 'id_barang_diminta', 'barang', 'id_barang', 'pengajuan_barang_diminta_foreign'],
        ['chat', 'id_pengajuan', 'pengajuan_tukar_tambah', 'id_pengajuan', 'chat_pengajuan_foreign'],
        ['chat', 'id_barang', 'barang', 'id_barang', 'chat_barang_foreign'],
        ['chat', 'id_pengguna_pemulai', 'pengguna', 'id_pengguna', 'chat_pengguna_pemulai_foreign'],
        ['pesan_chat', 'id_chat', 'chat', 'id_chat', 'pesan_chat_chat_foreign'],
        ['pesan_chat', 'id_pengguna', 'pengguna', 'id_pengguna', 'pesan_chat_pengguna_foreign'],
        ['transaksi', 'id_pengajuan', 'pengajuan_tukar_tambah', 'id_pengajuan', 'transaksi_pengajuan_foreign'],
        ['donasi', 'id_transaksi', 'transaksi', 'id_transaksi', 'donasi_transaksi_foreign'],
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach ($this->foreignKeys as [$tableName, $column, $referencedTable, $referencedColumn, $name]) {
            if ($this->foreignKeyExists($tableName, $column, $referencedTable, $referencedColumn)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($column, $referencedTable, $referencedColumn, $name): void {
                $table->foreign($column, $name)
                    ->references($referencedColumn)
                    ->on($referencedTable)
                    ->restrictOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (array_reverse($this->foreignKeys) as [$tableName, , , , $name]) {
            $wasAddedByThisMigration = collect(Schema::getForeignKeys($tableName))
                ->contains(fn (array $foreignKey): bool => $foreignKey['name'] === $name);

            if ($wasAddedByThisMigration) {
                Schema::table($tableName, function (Blueprint $table) use ($name): void {
                    $table->dropForeign($name);
                });
            }
        }
    }

    private function foreignKeyExists(
        string $tableName,
        string $column,
        string $referencedTable,
        string $referencedColumn,
    ): bool {
        return collect(Schema::getForeignKeys($tableName))->contains(
            fn (array $foreignKey): bool => $foreignKey['columns'] === [$column]
                && $foreignKey['foreign_table'] === $referencedTable
                && $foreignKey['foreign_columns'] === [$referencedColumn],
        );
    }
};
