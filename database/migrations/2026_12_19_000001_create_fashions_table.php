<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fashions', function (Blueprint $table) {
            $table->string('id_fashion', 20)->primary();
            $table->string('gambar');
            $table->string('nama_item', 150);
            $table->string('ukuran', 50);
            $table->string('warna', 50);
            $table->string('brand', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fashions');
    }
};
