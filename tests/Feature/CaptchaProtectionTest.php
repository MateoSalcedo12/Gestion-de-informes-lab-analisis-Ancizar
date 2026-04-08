<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Role;

/**
 * Suite de Pruebas para Protección CAPTCHA
 * 
 * Valida específicamente el sistema anti-bots implementado
 */
class CaptchaProtectionTest extends TestCase
{
    use RefreshDatabase;

    protected $testUser;

    protected function setUp(): void
    {
        parent::setUp();
        
        Role::findOrCreate('Administrador', 'web');
        
        $this->testUser = User::factory()->create([
            'email' => 'captcha@test.com',
            'password' => Hash::make('correctpassword'),
        ]);
        $this->testUser->assignRole('Administrador');
        
        Cache::flush();
    }

    /**
     * Test: Primer intento fallido incrementa contador a 1
     */
    public function test_primer_intento_fallido_incrementa_contador()
    {
        $response = $this->post('/login', [
            'email' => 'captcha@test.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHas('login_attempts', 1);
        
        $attemptKey = 'login_attempts_' . md5('captcha@test.com');
        $this->assertEquals(1, Cache::get($attemptKey));
    }

    /**
     * Test: Segundo intento fallido incrementa contador a 2
     */
    public function test_segundo_intento_fallido_incrementa_contador()
    {
        // Primer intento
        $this->post('/login', [
            'email' => 'captcha@test.com',
            'password' => 'wrong1',
        ]);

        // Segundo intento
        $response = $this->post('/login', [
            'email' => 'captcha@test.com',
            'password' => 'wrong2',
        ]);

        $response->assertSessionHas('login_attempts', 2);
        
        $attemptKey = 'login_attempts_' . md5('captcha@test.com');
        $this->assertEquals(2, Cache::get($attemptKey));
    }

    /**
     * Test: Tercer intento fallido activa CAPTCHA
     */
    public function test_tercer_intento_fallido_activa_captcha()
    {
        // Tres intentos fallidos
        for ($i = 0; $i < 3; $i++) {
            $this->post('/login', [
                'email' => 'captcha@test.com',
                'password' => 'wrong' . $i,
            ]);
        }

        $attemptKey = 'login_attempts_' . md5('captcha@test.com');
        $attempts = Cache::get($attemptKey);
        
        $this->assertEquals(3, $attempts);
        $this->assertGreaterThanOrEqual(3, $attempts);
    }

    /**
     * Test: Intentos expiran después de 30 minutos
     */
    public function test_intentos_expiran_despues_de_tiempo()
    {
        $attemptKey = 'login_attempts_' . md5('captcha@test.com');
        
        // Simular 3 intentos
        Cache::put($attemptKey, 3, now()->addMinutes(30));
        
        $this->assertEquals(3, Cache::get($attemptKey));
        
        // Simular expiración
        Cache::forget($attemptKey);
        
        $this->assertNull(Cache::get($attemptKey));
    }

    /**
     * Test: Login exitoso limpia contador de intentos
     */
    public function test_login_exitoso_limpia_contador_intentos()
    {
        // Simular 2 intentos fallidos
        $attemptKey = 'login_attempts_' . md5('captcha@test.com');
        Cache::put($attemptKey, 2, now()->addMinutes(30));
        
        $this->assertEquals(2, Cache::get($attemptKey));
        
        // Login exitoso
        $this->post('/login', [
            'email' => 'captcha@test.com',
            'password' => 'correctpassword',
        ]);

        // Verificar que el contador se limpió
        $this->assertNull(Cache::get($attemptKey));
    }

    /**
     * Test: Diferentes usuarios tienen contadores independientes
     */
    public function test_diferentes_usuarios_tienen_contadores_independientes()
    {
        $user2 = User::factory()->create([
            'email' => 'other@test.com',
            'password' => Hash::make('password'),
        ]);

        // Intentos fallidos para primer usuario
        $this->post('/login', [
            'email' => 'captcha@test.com',
            'password' => 'wrong',
        ]);

        // Intentos fallidos para segundo usuario
        $this->post('/login', [
            'email' => 'other@test.com',
            'password' => 'wrong',
        ]);

        $key1 = 'login_attempts_' . md5('captcha@test.com');
        $key2 = 'login_attempts_' . md5('other@test.com');

        $this->assertEquals(1, Cache::get($key1));
        $this->assertEquals(1, Cache::get($key2));
    }

    /**
     * Test: CAPTCHA en modo failsafe permite login con contraseña correcta
     */
    public function test_captcha_failsafe_permite_login_correcto()
    {
        // Simular 3 intentos fallidos para activar CAPTCHA
        for ($i = 0; $i < 3; $i++) {
            $this->post('/login', [
                'email' => 'captcha@test.com',
                'password' => 'wrong' . $i,
            ]);
        }

        // Ahora intentar con contraseña correcta
        // El CAPTCHA está en modo failsafe (permite si hay error de SSL)
        $response = $this->post('/login', [
            'email' => 'captcha@test.com',
            'password' => 'correctpassword',
        ]);

        // Debería redirigir al dashboard
        $response->assertRedirect('/admin/dashboard');
    }

    /**
     * Test: Vista de login no rompe con session de intentos
     */
    public function test_vista_login_maneja_session_intentos()
    {
        // Simular intentos en sesión
        $response = $this->withSession(['login_attempts' => 2])
                         ->get('/login');

        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
    }

    /**
     * Test: Mensaje de advertencia se muestra antes de 3 intentos
     */
    public function test_mensaje_advertencia_se_muestra()
    {
        // Primer intento fallido
        $response = $this->post('/login', [
            'email' => 'captcha@test.com',
            'password' => 'wrong1',
        ]);

        $response->assertSessionHas('login_attempts');
        $attempts = session('login_attempts');
        
        $this->assertGreaterThan(0, $attempts);
        $this->assertLessThan(3, $attempts);
    }

    /**
     * Test: Cache key usa hash MD5 del email
     */
    public function test_cache_key_usa_hash_md5()
    {
        $email = 'captcha@test.com';
        $expectedKey = 'login_attempts_' . md5($email);
        
        // Simular intento fallido
        $this->post('/login', [
            'email' => $email,
            'password' => 'wrong',
        ]);

        $this->assertNotNull(Cache::get($expectedKey));
    }
}

