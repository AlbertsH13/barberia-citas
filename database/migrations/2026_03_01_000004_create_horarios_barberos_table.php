<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('horarios_barberos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('barbero_id')
                ->constrained('barberos', 'id', 'fk_horarios_barbero')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->unsignedTinyInteger('dia_semana');
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->boolean('activo')->default(true)->index('idx_horarios_activo');
            $table->timestamps();

            $table->unique(['barbero_id', 'dia_semana'], 'uq_horarios_barbero_dia');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('horarios_barberos');
    }
};
