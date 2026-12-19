<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_return_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_return_id')->constrained()->cascadeOnDelete();
            $table->foreignId('inventory_id')->constrained('inventories')->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->string('condition', 20); // baik | rusak_ringan | rusak_berat
            $table->string('damage_note', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_return_details');
    }
};
