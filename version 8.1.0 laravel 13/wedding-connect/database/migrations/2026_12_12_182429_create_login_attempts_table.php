<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('login_attempts', function (Blueprint $table) {
            $table->id();
            $table->string('username', 50);
            $table->string('ip', 45);
            $table->boolean('exitoso')->default(false);
            $table->timestamp('fecha')->useCurrent();
            $table->index('fecha');
            $table->index('username');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('login_attempts');
    }
};