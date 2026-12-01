<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['customer', 'admin', 'agent'])
                ->default('customer')
                ->change();
        });
    }

    public function down(): void
    {
        // Delete agent users before rolling back, or this will fail.
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['customer', 'admin'])
                ->default('customer')
                ->change();
        });
    }
};