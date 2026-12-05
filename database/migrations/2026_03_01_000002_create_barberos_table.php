<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barberos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')
                ->nullable()
                ->unique('uq_barberos_user_id')
                ->constrained('users', 'id', 'fk_barberos_user')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->string('nombre_artistico', 120);
            $table->string('especialidad', 150)->nullable();
            $table->string('telefono_whatsapp', 30);
            $table->boolean('activo')->default(true)->index('idx_barberos_activo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barberos');
    }
};
