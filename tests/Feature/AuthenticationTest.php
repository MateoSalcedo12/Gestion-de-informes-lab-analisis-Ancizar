<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Role;

/**
 * Pruebas de Autenticación y CAPTCHA
 * 
 * Valida:
 * - Login correcto
 * - Login fallido
 * - Protección CAPTCHA
 * - Contador de intentos
 */
class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Crear rol Administrador
        Role::create(['name' => 'Administrador']);
        
        // Limpiar caché de intentos
        Cache::flush();
    }

    /**
     * Test: Login exitoso con credenciales correctas
     */
    public function test_login_exitoso_con_credenciales_correctas()
    {
        $user = User::factory()->create([
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
        ]);
        $user->assignRole('Administrador');

        $response = $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test: Login fallido con contraseña incorrecta
     */
    public function test_login_fallido_con_contrasena_incorrecta()
    {
        $user = User::factory()->create([
            'email' => 'user@test.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'user@test.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * Test: Contador de intentos fallidos se incrementa
     */
    public function test_contador_intentos_fallidos_se_incrementa()
    {
        $user = User::factory()->create([
            'email' => 'user@test.com',
            'password' => Hash::make('password123'),
        ]);

        // Primer intento fallido
        $response1 = $this->post('/login', [
            'email' => 'user@test.com',
            'password' => 'wrong1',
        ]);
        $response1->assertSessionHas('login_attempts', 1);

        // Segundo intento fallido
        $response2 = $this->post('/login', [
            'email' => 'user@test.com',
            'password' => 'wrong2',
        ]);
        $response2->assertSessionHas('login_attempts', 2);

        // Tercer intento fallido
        $response3 = $this->post('/login', [
            'email' => 'user@test.com',
            'password' => 'wrong3',
        ]);
        $response3->assertSessionHas('login_attempts', 3);
    }

    /**
     * Test: CAPTCHA aparece después de 3 intentos fallidos
     */
    public function test_captcha_aparece_despues_de_3_intentos()
    {
        $user = User::factory()->create([
            'email' => 'user@test.com',
            'password' => Hash::make('password123'),
        ]);

        // Simular 3 intentos fallidos
        for ($i = 0; $i < 3; $i++) {
            $this->post('/login', [
                'email' => 'user@test.com',
                'password' => 'wrong',
            ]);
        }

        // Verificar que el cache tiene el contador
        $attemptKey = 'login_attempts_' . md5('user@test.com');
        $this->assertEquals(3, Cache::get($attemptKey));
    }

    /**
     * Test: Login exitoso limpia contador de intentos
     */
    public function test_login_exitoso_limpia_contador()
    {
        $user = User::factory()->create([
            'email' => 'user@test.com',
            'password' => Hash::make('password123'),
        ]);
        $user->assignRole('Administrador');

        // Simular 2 intentos fallidos
        for ($i = 0; $i < 2; $i++) {
            $this->post('/login', [
                'email' => 'user@test.com',
                'password' => 'wrong',
            ]);
        }

        // Login exitoso
        $this->post('/login', [
            'email' => 'user@test.com',
            'password' => 'password123',
        ]);

        // Verificar que el contador se limpió
        $attemptKey = 'login_attempts_' . md5('user@test.com');
        $this->assertNull(Cache::get($attemptKey));
    }

    /**
     * Test: Vista de login se muestra correctamente
     */
    public function test_vista_login_se_muestra()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
    }

    /**
     * Test: Logout funciona correctamente
     */
    public function test_logout_funciona_correctamente()
    {
        $user = User::factory()->create();
        
        $this->actingAs($user);
        
        $response = $this->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    /**
     * Test: Usuario no autenticado no puede acceder a rutas protegidas
     */
    public function test_usuario_no_autenticado_no_puede_acceder_rutas_protegidas()
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/login');
    }
}

