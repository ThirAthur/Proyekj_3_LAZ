<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number')->unique(); // No Bukti e.g. KM0138
            $table->string('type'); // masuk, keluar
            $table->date('date');
            $table->foreignId('coa_id')->constrained('chart_of_accounts');
            $table->foreignId('muzaki_id')->nullable()->constrained('muzakis')->nullOnDelete();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->decimal('amount', 15, 2);
            $table->string('payment_method')->default('tunai'); // tunai, transfer
            $table->text('description')->nullable();
            $table->string('classification')->nullable(); // e.g. ZAKAT MAL INDIVIDU
            $table->foreignId('recorded_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
