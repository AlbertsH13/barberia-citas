<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('telefono', 30)->nullable()->after('email')->index('idx_users_telefono');
            $table->enum('rol', ['admin', 'barbero', 'cliente'])
                ->default('cliente')
                ->after('telefono')
                ->index('idx_users_rol');
            $table->foreignId('barbero_favorito_id')
                ->nullable()
                ->after('rol')
                ->index('idx_users_barbero_favorito')
                ->constrained('barberos', 'id', 'fk_users_barbero_favorito')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('servicio_favorito_id')
                ->nullable()
                ->after('barbero_favorito_id')
                ->index('idx_users_servicio_favorito')
                ->constrained('servicios', 'id', 'fk_users_servicio_favorito')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('barbero_favorito_id');
            $table->dropConstrainedForeignId('servicio_favorito_id');
            $table->dropIndex('idx_users_telefono');
            $table->dropIndex('idx_users_rol');
            $table->dropColumn(['telefono', 'rol']);
        });
    }
};
