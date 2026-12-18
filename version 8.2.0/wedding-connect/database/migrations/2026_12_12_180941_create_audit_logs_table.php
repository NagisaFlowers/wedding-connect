<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Crear tabla sin FK
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci';

            $table->id();
            $table->integer('admin_id')->nullable();   // 👈 int + nullable
            $table->string('accion', 50);
            $table->string('entidad', 50);
            $table->unsignedBigInteger('entidad_id')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamp('fecha')->useCurrent();

            $table->index('fecha');
            $table->index('entidad');
        });

        // 2. Agregar FK manual
        DB::statement('
            ALTER TABLE audit_logs
            ADD CONSTRAINT audit_logs_admin_id_foreign
            FOREIGN KEY (admin_id) REFERENCES administradores(id) ON DELETE SET NULL
        ');
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};