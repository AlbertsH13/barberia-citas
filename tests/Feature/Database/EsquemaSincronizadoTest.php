<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;

test('el esquema incluye la tabla migrations y las columnas de failed_jobs', function (): void {
    expect(Schema::hasTable('migrations'))->toBeTrue()
        ->and(Schema::hasColumns('failed_jobs', ['connection', 'queue']))->toBeTrue();
});

test('el esquema conserva los indices nombrados esperados', function (): void {
    $indicesFailedJobs = collect(Schema::getIndexes('failed_jobs'))->pluck('name');
    $indicesCitas = collect(Schema::getIndexes('citas'))->pluck('name');
    $indicesUsers = collect(Schema::getIndexes('users'))->pluck('name');

    expect($indicesFailedJobs)->toContain('idx_failed_jobs_connection_queue_failed_at')
        ->and($indicesCitas)->toContain('idx_citas_cliente_id')
        ->and($indicesUsers)->toContain('uq_users_email');
});

test('la plantilla sql declara las quince tablas y el ajuste de failed_jobs', function (): void {
    $sql = (string) file_get_contents(database_path('sql/01_schema_template.sql'));

    $tablas = [
        'migrations',
        'users',
        'barberos',
        'horarios_barberos',
        'bloqueos_horarios',
        'servicios',
        'citas',
        'cita_servicio',
        'password_reset_tokens',
        'sessions',
        'cache',
        'cache_locks',
        'jobs',
        'job_batches',
        'failed_jobs',
    ];

    foreach ($tablas as $tabla) {
        expect($sql)->toContain("CREATE TABLE IF NOT EXISTS `{$tabla}`");
    }

    expect($sql)->toContain('`connection` VARCHAR(255) NOT NULL')
        ->and($sql)->toContain('`queue` VARCHAR(255) NOT NULL')
        ->and($sql)->toContain('INDEX `idx_failed_jobs_connection_queue_failed_at`');
});
