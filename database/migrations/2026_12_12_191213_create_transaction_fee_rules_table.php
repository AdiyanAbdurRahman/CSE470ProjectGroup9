<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_fee_rules', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_type', 50)->unique();
            $table->enum('fee_type', ['percentage', 'fixed']);
            $table->decimal('fee_value', 10, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_fee_rules');
    }
};
