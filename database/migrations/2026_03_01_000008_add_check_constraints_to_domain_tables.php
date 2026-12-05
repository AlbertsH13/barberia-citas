<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * @var array<string, array{table: string, expression: string}>
     */
    private array $checks = [
        'chk_servicios_duracion' => [
            'table' => 'servicios',
            'expression' => '`duracion_minutos` > 0',
        ],
        'chk_servicios_precio' => [
            'table' => 'servicios',
            'expression' => '`precio_referencial` >= 0',
        ],
        'chk_horarios_dia_semana' => [
            'table' => 'horarios_barberos',
            'expression' => '`dia_semana` BETWEEN 0 AND 6',
        ],
        'chk_horarios_rango' => [
            'table' => 'horarios_barberos',
            'expression' => '`hora_fin` > `hora_inicio`',
        ],
        'chk_bloqueos_rango' => [
            'table' => 'bloqueos_horarios',
            'expression' => '`fecha_fin` > `fecha_inicio`',
        ],
        'chk_citas_rango_hora' => [
            'table' => 'citas',
            'expression' => '`hora_fin` > `hora_inicio`',
        ],
        'chk_citas_duracion' => [
            'table' => 'citas',
            'expression' => '`duracion_total_minutos` > 0',
        ],
        'chk_citas_total' => [
            'table' => 'citas',
            'expression' => '`total_referencial` >= 0',
        ],
        'chk_cita_servicio_duracion' => [
            'table' => 'cita_servicio',
            'expression' => '`duracion_minutos_momento` > 0',
        ],
        'chk_cita_servicio_precio' => [
            'table' => 'cita_servicio',
            'expression' => '`precio_referencial_momento` >= 0',
        ],
    ];

    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach ($this->checks as $name => $check) {
            if ($this->existeRestriccion($check['table'], $name)) {
                continue;
            }

            DB::statement(sprintf(
                'ALTER TABLE `%s` ADD CONSTRAINT `%s` CHECK (%s)',
                $check['table'],
                $name,
                $check['expression'],
            ));
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach (array_reverse($this->checks, true) as $name => $check) {
            if (! $this->existeRestriccion($check['table'], $name)) {
                continue;
            }

            DB::statement(sprintf(
                'ALTER TABLE `%s` DROP CHECK `%s`',
                $check['table'],
                $name,
            ));
        }
    }

    private function existeRestriccion(string $table, string $constraint): bool
    {
        $resultado = DB::selectOne(
            'SELECT 1 FROM information_schema.TABLE_CONSTRAINTS
             WHERE CONSTRAINT_SCHEMA = ? AND TABLE_NAME = ? AND CONSTRAINT_NAME = ?
             LIMIT 1',
            [DB::getDatabaseName(), $table, $constraint],
        );

        return $resultado !== null;
    }
};
