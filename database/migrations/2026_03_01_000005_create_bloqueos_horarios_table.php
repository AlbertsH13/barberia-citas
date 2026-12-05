<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bloqueos_horarios', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('barbero_id')
                ->constrained('barberos', 'id', 'fk_bloqueos_barbero')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_fin');
            $table->string('motivo', 255)->nullable();
            $table->timestamps();

            $table->index(['barbero_id', 'fecha_inicio', 'fecha_fin'], 'idx_bloqueos_barbero_rango');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bloqueos_horarios');
    }
};
