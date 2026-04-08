<?php

namespace Database\Factories;

use App\Models\Muestra;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory para generar datos de prueba de Muestras
 */
class MuestraFactory extends Factory
{
    protected $model = Muestra::class;

    public function definition(): array
    {
        $tiposAgua = [
            'Agua potable',
            'Agua tratada',
            'Agua cruda',
            'Agua subterranea',
            'Agua superficial',
            'ARnD',
        ];

        $estados = ['Pendiente', 'En Proceso', 'Completado', 'Rechazado'];

        return [
            'codigo_muestra' => 'TEST-' . $this->faker->unique()->numberBetween(1000, 9999),
            'numero_muestra' => (string)$this->faker->numberBetween(1, 1000),
            'cliente' => $this->faker->company(),
            'direccion' => $this->faker->address(),
            'telefono' => $this->faker->phoneNumber(),
            'email' => $this->faker->safeEmail(),
            'tipo_muestra' => $this->faker->randomElement($tiposAgua),
            'tipo_agua' => $this->faker->randomElement($tiposAgua),
            'estado' => $this->faker->randomElement($estados),
            'fecha_ins' => $this->faker->date(),
            'hora_ins' => $this->faker->time(),
            'fecha_asig' => $this->faker->date(),
            'hora_asig' => $this->faker->time(),
            'lugar_toma' => $this->faker->address(),
            'aspecto' => $this->faker->randomElement(['Claro', 'Turbio', 'Ligeramente turbia']),
            'recibido_por' => $this->faker->randomElement(['Coordinador', 'Auxiliar', 'Técnico']),
            'parametros' => $this->faker->randomElement(['pH', 'Temperatura', 'Conductividad']),
            'asignado_a' => $this->faker->randomElement(['In Situ', 'Laboratorio']),
            'fecha_asignacion' => $this->faker->date(),
            'fecha_analisis' => $this->faker->date(),
            'tiempo_real_analisis' => $this->faker->numberBetween(1, 10),
            'tiempo_planificado_analisis' => $this->faker->numberBetween(1, 10),
            'cumplimiento_tiempo_analisis' => $this->faker->randomElement(['Cumple', 'No cumple']),
            'codigo_informe' => 'INF-' . $this->faker->unique()->numberBetween(1000, 9999),
            'fecha_emision' => $this->faker->date(),
            'tiempo_servicio' => $this->faker->numberBetween(1, 30),
            'cumplimiento_reporte' => $this->faker->randomElement(['Cumple', 'No cumple']),
            'fecha_disposicion' => $this->faker->date(),
            'responsable' => $this->faker->randomElement(['Coordinador', 'Auxiliar']),
            'observaciones' => $this->faker->optional()->sentence(),
            'desviaciones_texto' => $this->faker->optional()->paragraph(),
            'observaciones_personalizadas' => $this->faker->optional()->paragraph(),
            'regla_decision_texto' => $this->faker->optional()->paragraph(),
            'version_texto' => $this->faker->optional()->sentence(),
        ];
    }

    /**
     * Muestra con tipo de agua potable
     */
    public function aguaPotable(): static
    {
        return $this->state(fn (array $attributes) => [
            'tipo_agua' => 'Agua potable',
            'tipo_muestra' => 'Agua potable',
        ]);
    }

    /**
     * Muestra con tipo ARnD (requiere IDEAM)
     */
    public function aguaMarina(): static
    {
        return $this->state(fn (array $attributes) => [
            'tipo_agua' => 'ARnD',
            'tipo_muestra' => 'ARnD',
        ]);
    }

    /**
     * Muestra con todos los campos personalizados
     */
    public function conCamposPersonalizados(): static
    {
        return $this->state(fn (array $attributes) => [
            'desviaciones_texto' => 'Desviación de prueba completa',
            'observaciones_personalizadas' => 'Observaciones detalladas de prueba',
            'regla_decision_texto' => 'Regla de decisión específica',
            'version_texto' => 'Versión 1.0: Esta versión reemplaza a la anterior',
        ]);
    }
}

