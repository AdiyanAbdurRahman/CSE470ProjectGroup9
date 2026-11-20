<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('beneficiary_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nickname', 50);
            $table->timestamps();
            $table->unique(['user_id', 'beneficiary_user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beneficiaries');
    }
};