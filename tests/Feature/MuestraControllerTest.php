<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Muestra;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

/**
 * Pruebas de Integración para MuestraController
 * 
 * Valida:
 * - Endpoints HTTP
 * - Autorización
 * - CRUD de muestras
 * - Generación de informes
 */
class MuestraControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $usuario;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Crear roles
        Role::findOrCreate('Administrador', 'web');
        Role::findOrCreate('Usuario', 'web');
        
        // Crear usuarios de prueba
        $this->admin = User::factory()->create();
        $this->admin->assignRole('Administrador');
        
        $this->usuario = User::factory()->create();
        $this->usuario->assignRole('Usuario');
    }

    /**
     * Test: Usuario autenticado puede acceder al dashboard
     */
    public function test_usuario_autenticado_puede_acceder_dashboard()
    {
        $response = $this->actingAs($this->admin)
                         ->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard');
    }

    /**
     * Test: Usuario no autenticado es redirigido al login
     */
    public function test_usuario_no_autenticado_es_redirigido()
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/login');
    }

    /**
     * Test: Guardar desviaciones en una muestra
     */
    public function test_puede_guardar_desviaciones()
    {
        $muestra = Muestra::factory()->create();

        $response = $this->actingAs($this->admin)
                         ->post('/muestras/guardar-desviaciones', [
                             'muestra_id' => $muestra->id,
                             'desviaciones_texto' => 'Desviación de prueba',
                         ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('muestras', [
            'id' => $muestra->id,
            'desviaciones_texto' => 'Desviación de prueba',
        ]);
    }

    /**
     * Test: Obtener desviaciones de una muestra
     */
    public function test_puede_obtener_desviaciones()
    {
        $muestra = Muestra::factory()->create([
            'desviaciones_texto' => 'Desviación existente',
        ]);

        $response = $this->actingAs($this->admin)
                         ->get("/muestras/obtener-desviaciones/{$muestra->id}");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'desviaciones_texto' => 'Desviación existente',
        ]);
    }

    /**
     * Test: Guardar observaciones personalizadas
     */
    public function test_puede_guardar_observaciones()
    {
        $muestra = Muestra::factory()->create();

        $response = $this->actingAs($this->admin)
                         ->post('/muestras/guardar-observaciones', [
                             'muestra_id' => $muestra->id,
                             'observaciones_personalizadas' => 'Observación de prueba',
                         ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
    }

    /**
     * Test: Guardar regla de decisión
     */
    public function test_puede_guardar_regla_decision()
    {
        $muestra = Muestra::factory()->create();

        $response = $this->actingAs($this->admin)
                         ->post('/muestras/guardar-regla-decision', [
                             'muestra_id' => $muestra->id,
                             'regla_decision_texto' => 'Regla de prueba',
                         ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
    }

    /**
     * Test: Guardar versión
     */
    public function test_puede_guardar_version()
    {
        $muestra = Muestra::factory()->create();

        $response = $this->actingAs($this->admin)
                         ->post('/muestras/guardar-version', [
                             'muestra_id' => $muestra->id,
                             'version_texto' => 'Versión 1.0',
                         ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
    }

    /**
     * Test: Generar informe PDF
     */
    public function test_puede_generar_informe_pdf()
    {
        $muestra = Muestra::factory()->create([
            'tipo_agua' => 'Agua potable',
        ]);

        $response = $this->actingAs($this->admin)
                         ->get("/muestras/{$muestra->id}/informe");

        $response->assertStatus(200);
        $response->assertViewIs('reports.informe_agua_marina');
    }

    /**
     * Test: Generar informe con IDEAM para agua marina
     */
    public function test_generar_informe_agua_marina_con_ideam()
    {
        $muestra = Muestra::factory()->create([
            'tipo_agua' => 'ARnD',
        ]);

        $response = $this->actingAs($this->admin)
                         ->get("/muestras/{$muestra->id}/informe");

        $response->assertStatus(200);
        $response->assertViewIs('reports.informe_agua_marina_con_ideam');
    }

    /**
     * Test: Validar campos requeridos al guardar desviaciones
     */
    public function test_validacion_campos_requeridos_desviaciones()
    {
        $response = $this->actingAs($this->admin)
                         ->post('/muestras/guardar-desviaciones', [
                             // Sin muestra_id
                             'desviaciones_texto' => 'Texto',
                         ]);

        $response->assertStatus(422); // Unprocessable Entity
    }

    /**
     * Test: No se puede guardar en muestra inexistente
     */
    public function test_no_puede_guardar_en_muestra_inexistente()
    {
        $response = $this->actingAs($this->admin)
                         ->post('/muestras/guardar-desviaciones', [
                             'muestra_id' => 99999,
                             'desviaciones_texto' => 'Texto',
                         ]);

        $response->assertStatus(404);
    }
}

