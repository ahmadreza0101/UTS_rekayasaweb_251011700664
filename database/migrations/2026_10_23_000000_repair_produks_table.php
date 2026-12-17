<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table): void {
            if (! Schema::hasColumn('produks', 'nama_produk')) {
                $table->string('nama_produk')->default('Produk lama');
            }

            if (! Schema::hasColumn('produks', 'kategori')) {
                $table->string('kategori')->default('Lainnya');
            }

            if (! Schema::hasColumn('produks', 'deskripsi')) {
                $table->text('deskripsi')->nullable();
            }

            if (! Schema::hasColumn('produks', 'harga')) {
                $table->integer('harga')->default(0);
            }

            if (! Schema::hasColumn('produks', 'stok')) {
                $table->integer('stok')->default(0);
            }
        });
    }

    public function down(): void
    {
        // Keep these compatibility columns so existing product data is never dropped.
    }
};
