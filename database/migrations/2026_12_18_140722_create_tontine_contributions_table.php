<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tontine_contributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tontine_group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tontine_member_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('round_number');
            $table->date('due_date');
            $table->decimal('amount_due', 15, 2);
            $table->decimal('amount_paid', 15, 2)->default(0.00);
            $table->decimal('interest_or_bid_rate', 5, 2)->default(0.00);
            $table->enum('status', ['paid', 'late', 'unpaid'])->default('unpaid');
            $table->date('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tontine_contributions');
    }
};
