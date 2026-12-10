<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scheduled_transfers', function (Blueprint $table) {
            $table->id();

            // Sender
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('receiver_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->decimal('amount', 12, 2);
            $table->date('scheduled_for');
            $table->string('note', 150)->nullable();

            $table->enum('status', ['pending', 'completed', 'failed', 'cancelled'])
                ->default('pending');

            // Filled in when the transfer runs
            $table->string('transfer_reference')->nullable();
            $table->string('failure_reason')->nullable();
            $table->timestamp('processed_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'scheduled_for']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scheduled_transfers');
    }
};