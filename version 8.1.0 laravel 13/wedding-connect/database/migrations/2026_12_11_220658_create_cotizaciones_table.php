<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Crear tabla SIN FK y con el mismo collation que clientes
        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_general_ci'; // 👈 mismo que clientes

            $table->id();
            $table->integer('cliente_id'); // 👈 INT (sin unsigned), igual que clientes.id
            $table->string('folio', 20)->unique();
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('descuento', 10, 2)->default(0);
            $table->decimal('iva', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->decimal('anticipo', 10, 2)->default(0);
            $table->text('notas')->nullable();
            $table->json('servicios')->nullable();
            $table->enum('estado', ['borrador', 'enviada', 'aceptada', 'rechazada'])->default('borrador');
            $table->date('fecha_validez')->nullable();
            $table->timestamp('fecha_creacion')->useCurrent();
        });

        // 2. Agregar FK manualmente con SQL directo
        DB::statement('
            ALTER TABLE cotizaciones
            ADD CONSTRAINT cotizaciones_cliente_id_foreign
            FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
        ');
    }

    public function down(): void
    {
        Schema::dropIfExists('cotizaciones');
    }
};