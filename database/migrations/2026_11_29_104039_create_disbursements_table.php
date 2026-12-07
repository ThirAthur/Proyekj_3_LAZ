<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disbursements', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_number')->unique(); // No Bukti e.g. KK0042
            $table->foreignId('program_id')->constrained('programs');
            $table->foreignId('coa_id')->constrained('chart_of_accounts');
            $table->string('recipient_name');
            $table->decimal('amount', 15, 2);
            $table->date('date');
            $table->string('payment_method')->default('tunai');
            $table->text('description')->nullable();
            $table->string('classification')->nullable();
            $table->foreignId('recorded_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disbursements');
    }
};
