<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 150);
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('location_id')->constrained()->restrictOnDelete();
            $table->text('description')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);

            // Stok dibedakan per kondisi (BR: kondisi dan ketersediaan itu berbeda)
            $table->unsignedInteger('qty_baik')->default(0);          // siap dipinjam
            $table->unsignedInteger('qty_rusak_ringan')->default(0);
            $table->unsignedInteger('qty_rusak_berat')->default(0);
            $table->unsignedInteger('qty_perbaikan')->default(0);
            $table->unsignedInteger('qty_dipinjam')->default(0);      // diubah otomatis oleh peminjaman/pengembalian

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
