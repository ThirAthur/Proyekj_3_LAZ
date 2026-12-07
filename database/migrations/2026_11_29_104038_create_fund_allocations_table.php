<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fund_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions');
            $table->string('pos_name'); // e.g. Fakir Miskin 50%, Amilin 12.5%, Sabilillah Jamiyyah 25%
            $table->string('pos_key'); // e.g. fakir_miskin, amilin, sabilillah_jamiyyah, sabilillah_pengelola
            $table->decimal('percentage', 8, 4);
            $table->decimal('amount', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fund_allocations');
    }
};
