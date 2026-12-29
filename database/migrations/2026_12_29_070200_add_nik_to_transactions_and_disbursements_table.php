<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('donor_nik', 20)->nullable()->after('muzaki_id');
        });

        Schema::table('disbursements', function (Blueprint $table) {
            $table->string('recipient_nik', 20)->nullable()->after('recipient_name');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('donor_nik');
        });

        Schema::table('disbursements', function (Blueprint $table) {
            $table->dropColumn('recipient_nik');
        });
    }
};
