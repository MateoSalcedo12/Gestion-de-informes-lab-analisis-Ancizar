<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Muestra;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Pruebas Unitarias para el Modelo Muestra
 * 
 * Valida:
 * - Creación de muestras
 * - Validación de datos
 * - Relaciones
 * - Métodos personalizados
 */
class MuestraTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: Crear una muestra con datos válidos
     */
    public function test_puede_crear_muestra_con_datos_validos()
    {
        $muestra = Muestra::create([
            'codigo_muestra' => 'TEST-001',
            'numero_muestra' => '1',
            'cliente' => 'Cliente de Prueba',
            'direccion' => 'Calle 123',
            'telefono' => '1234567890',
            'email' => 'test@example.com',
            'tipo_muestra' => 'Agua potable',
            'tipo_agua' => 'Agua potable',
            'estado' => 'Bueno',
            'fecha_ins' => '2025-01-01',
            'hora_ins' => '10:00:00',
        ]);

        $this->assertDatabaseHas('muestras', [
            'codigo_muestra' => 'TEST-001',
            'cliente' => 'Cliente de Prueba',
        ]);
        
        $this->assertEquals('TEST-001', $muestra->codigo_muestra);
        $this->assertEquals('Cliente de Prueba', $muestra->cliente);
    }

    /**
     * Test: Validar campos fillable
     */
    public function test_campos_fillable_estan_definidos()
    {
        $muestra = new Muestra();
        
        $fillable = $muestra->getFillable();
        
        $this->assertContains('codigo_muestra', $fillable);
        $this->assertContains('cliente', $fillable);
        $this->assertContains('desviaciones_texto', $fillable);
        $this->assertContains('observaciones_personalizadas', $fillable);
        $this->assertContains('regla_decision_texto', $fillable);
        $this->assertContains('version_texto', $fillable);
    }

    /**
     * Test: Validar que los campos de texto personalizados sean nullable
     */
    public function test_campos_personalizados_son_nullable()
    {
        $muestra = Muestra::create([
            'codigo_muestra' => 'TEST-002',
            'numero_muestra' => '2',
            'cliente' => 'Cliente 2',
            'tipo_muestra' => 'Agua tratada',
            'tipo_agua' => 'Agua tratada',
            'estado' => 'Bueno',
            'fecha_ins' => '2025-01-01',
            'hora_ins' => '10:00:00',
            // No incluimos los campos personalizados
        ]);

        $this->assertNull($muestra->desviaciones_texto);
        $this->assertNull($muestra->observaciones_personalizadas);
        $this->assertNull($muestra->regla_decision_texto);
        $this->assertNull($muestra->version_texto);
    }

    /**
     * Test: Actualizar campos personalizados
     */
    public function test_puede_actualizar_campos_personalizados()
    {
        $muestra = Muestra::create([
            'codigo_muestra' => 'TEST-003',
            'numero_muestra' => '3',
            'cliente' => 'Cliente 3',
            'tipo_muestra' => 'Agua cruda',
            'tipo_agua' => 'Agua cruda',
            'estado' => 'Bueno',
            'fecha_ins' => '2025-01-01',
            'hora_ins' => '10:00:00',
        ]);

        $muestra->update([
            'desviaciones_texto' => 'Desviación de prueba',
            'observaciones_personalizadas' => 'Observación de prueba',
            'regla_decision_texto' => 'Regla de prueba',
            'version_texto' => 'Versión 1.0',
        ]);

        $this->assertEquals('Desviación de prueba', $muestra->fresh()->desviaciones_texto);
        $this->assertEquals('Observación de prueba', $muestra->fresh()->observaciones_personalizadas);
        $this->assertEquals('Regla de prueba', $muestra->fresh()->regla_decision_texto);
        $this->assertEquals('Versión 1.0', $muestra->fresh()->version_texto);
    }

    /**
     * Test: Validar formato de email
     */
    public function test_email_debe_tener_formato_valido()
    {
        $this->expectException(\Illuminate\Database\QueryException::class);
        
        // Intentar crear con email inválido (si hay validación en BD)
        // Este test depende de las validaciones de la base de datos
    }

    /**
     * Test: Código de muestra debe ser único
     */
    public function test_codigo_muestra_debe_ser_unico()
    {
        Muestra::create([
            'codigo_muestra' => 'UNIQUE-001',
            'numero_muestra' => '1',
            'cliente' => 'Cliente A',
            'tipo_muestra' => 'Agua potable',
            'tipo_agua' => 'Agua potable',
            'estado' => 'Bueno',
            'fecha_ins' => '2025-01-01',
            'hora_ins' => '10:00:00',
        ]);

        // Intentar crear otra muestra con el mismo código debería fallar
        $this->expectException(\Illuminate\Database\QueryException::class);
        
        Muestra::create([
            'codigo_muestra' => 'UNIQUE-001',
            'numero_muestra' => '2',
            'cliente' => 'Cliente B',
            'tipo_muestra' => 'Agua potable',
            'tipo_agua' => 'Agua potable',
            'estado' => 'Bueno',
            'fecha_ins' => '2025-01-01',
            'hora_ins' => '10:00:00',
        ]);
    }

    /**
     * Test: Validar tipos de agua permitidos
     */
    public function test_tipos_agua_validos()
    {
        $tiposValidos = [
            'Agua potable',
            'Agua tratada',
            'Agua cruda',
            'Agua subterranea',
            'Agua superficial',
            'Agua residual',
            'Agua de mar',
        ];

        foreach ($tiposValidos as $index => $tipo) {
            $muestra = Muestra::create([
                'codigo_muestra' => 'TIPO-' . ($index + 1),
                'numero_muestra' => (string)($index + 1),
                'cliente' => 'Cliente Test',
                'tipo_muestra' => $tipo,
                'tipo_agua' => $tipo,
                'estado' => 'Bueno',
                'fecha_ins' => '2025-01-01',
                'hora_ins' => '10:00:00',
            ]);

            $this->assertEquals($tipo, $muestra->tipo_agua);
        }
    }
}

