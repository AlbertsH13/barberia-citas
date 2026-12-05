<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cita_servicio', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('cita_id')
                ->constrained('citas', 'id', 'fk_cita_servicio_cita')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('servicio_id')
                ->index('idx_cita_servicio_servicio')
                ->constrained('servicios', 'id', 'fk_cita_servicio_servicio')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->decimal('precio_referencial_momento', 10, 2);
            $table->unsignedSmallInteger('duracion_minutos_momento');
            $table->timestamps();

            $table->unique(['cita_id', 'servicio_id'], 'uq_cita_servicio_par');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cita_servicio');
    }
};
