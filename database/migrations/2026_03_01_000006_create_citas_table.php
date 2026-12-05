<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table): void {
            $table->id();
            $table->string('codigo_reserva', 24)->unique('uq_citas_codigo_reserva');
            $table->foreignId('cliente_id')
                ->nullable()
                ->index('idx_citas_cliente_id')
                ->constrained('users', 'id', 'fk_citas_cliente')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('barbero_id')
                ->constrained('barberos', 'id', 'fk_citas_barbero')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->string('cliente_nombre', 150);
            $table->string('cliente_telefono', 30)->index('idx_citas_cliente_telefono');
            $table->date('fecha');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->unsignedSmallInteger('duracion_total_minutos');
            $table->decimal('total_referencial', 10, 2)->default(0.00);
            $table->enum('estado', [
                'pendiente_confirmacion',
                'confirmada',
                'completada',
                'cancelada',
                'no_asistio',
            ])->default('pendiente_confirmacion');
            $table->boolean('es_reserva_invitado')->default(true);
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->index(['barbero_id', 'fecha', 'estado'], 'idx_citas_barbero_fecha_estado');
            $table->index(['fecha', 'hora_inicio', 'hora_fin'], 'idx_citas_fecha_hora');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
