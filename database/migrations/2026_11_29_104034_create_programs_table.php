<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category'); // pendidikan, dakwah, soskes, ekonomi, kemanusiaan
            $table->boolean('is_main')->default(false); // 5 program utama
            $table->foreignId('parent_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->text('purpose')->nullable();
            $table->decimal('target_fund', 15, 2)->default(0);
            $table->decimal('allocated_fund', 15, 2)->default(0);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('draft'); // draft, pending_approval, approved, rejected, completed
            $table->foreignId('proposed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
