<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_alat_id')->constrained('kategori_alats')->onDelete('restrict');
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_per_hari', 10, 2);
            $table->integer('stok');
            $table->string('foto')->nullable();
            $table->enum('kondisi', ['baik', 'rusak ringan', 'rusak berat'])->default('baik');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alats');
    }
};
