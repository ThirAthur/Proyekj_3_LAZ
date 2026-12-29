<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('disbursements', function (Blueprint $table) {
            $table->string('program_code', 50)->nullable()->after('program_id');
            $table->string('program_type', 20)->nullable()->after('program_code'); // langsung | tidak_langsung
            $table->string('recipient_kk', 20)->nullable()->after('recipient_name');
            $table->text('ktp_address')->nullable()->after('recipient_nik');
            $table->string('ktp_subdistrict', 100)->nullable()->after('ktp_address');
            $table->text('domicile_address')->nullable()->after('ktp_subdistrict');
            $table->string('domicile_subdistrict', 100)->nullable()->after('domicile_address');
            $table->date('birth_date')->nullable()->after('domicile_subdistrict');
            $table->string('gender', 20)->nullable()->after('birth_date');
            $table->string('religion', 30)->nullable()->after('gender');
        });
    }

    public function down(): void
    {
        Schema::table('disbursements', function (Blueprint $table) {
            $table->dropColumn([
                'program_code',
                'program_type',
                'recipient_kk',
                'ktp_address',
                'ktp_subdistrict',
                'domicile_address',
                'domicile_subdistrict',
                'birth_date',
                'gender',
                'religion',
            ]);
        });
    }
};
