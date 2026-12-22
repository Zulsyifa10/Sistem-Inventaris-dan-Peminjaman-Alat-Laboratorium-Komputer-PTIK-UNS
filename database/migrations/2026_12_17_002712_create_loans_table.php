<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('loan_number', 30)->unique();
            $table->string('borrower_type', 20); // mahasiswa, dosen, staf
            $table->string('borrower_name', 100);
            $table->string('nim', 20)->nullable();
            $table->string('nip', 30)->nullable();
            $table->string('contact', 30);
            $table->date('loan_date');
            $table->date('expected_return_date');
            $table->text('purpose');
            $table->string('status', 30)->default('menunggu');
            $table->text('rejection_reason')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
