<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

/**
 * Pruebas Unitarias para el Modelo User
 * 
 * Valida:
 * - Creación de usuarios
 * - Autenticación
 * - Roles y permisos
 * - Validación de datos
 */
class UserTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Crear roles necesarios para las pruebas
        Role::findOrCreate('Administrador', 'web');
        Role::findOrCreate('Usuario', 'web');
        Role::findOrCreate('Director', 'web');
    }

    /**
     * Test: Crear un usuario con datos válidos
     */
    public function test_puede_crear_usuario_con_datos_validos()
    {
        $user = User::create([
            'name' => 'Usuario de Prueba',
            'email' => 'usuario@test.com',
            'password' => Hash::make('password123'),
        ]);

        $this->assertDatabaseHas('users', [
            'name' => 'Usuario de Prueba',
            'email' => 'usuario@test.com',
        ]);
        
        $this->assertEquals('Usuario de Prueba', $user->name);
    }

    /**
     * Test: La contraseña debe estar encriptada
     */
    public function test_contrasena_esta_encriptada()
    {
        $password = 'password123';
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make($password),
        ]);

        $this->assertTrue(Hash::check($password, $user->password));
        $this->assertNotEquals($password, $user->password);
    }

    /**
     * Test: Email debe ser único
     */
    public function test_email_debe_ser_unico()
    {
        User::create([
            'name' => 'Usuario 1',
            'email' => 'duplicado@test.com',
            'password' => Hash::make('password'),
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);
        
        User::create([
            'name' => 'Usuario 2',
            'email' => 'duplicado@test.com',
            'password' => Hash::make('password'),
        ]);
    }

    /**
     * Test: Usuario puede tener rol de Administrador
     */
    public function test_usuario_puede_tener_rol_administrador()
    {
        $user = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
        ]);

        $user->assignRole('Administrador');

        $this->assertTrue($user->hasRole('Administrador'));
    }

    /**
     * Test: Usuario puede tener múltiples roles
     */
    public function test_usuario_puede_tener_multiples_roles()
    {
        $user = User::create([
            'name' => 'Multi Role User',
            'email' => 'multirole@test.com',
            'password' => Hash::make('password'),
        ]);

        $user->assignRole(['Administrador', 'Usuario']);

        $this->assertTrue($user->hasRole('Administrador'));
        $this->assertTrue($user->hasRole('Usuario'));
    }

    /**
     * Test: Verificar campos fillable
     */
    public function test_campos_fillable_estan_definidos()
    {
        $user = new User();
        $fillable = $user->getFillable();

        $this->assertContains('name', $fillable);
        $this->assertContains('email', $fillable);
        $this->assertContains('password', $fillable);
    }

    /**
     * Test: Campos hidden no deben ser visibles
     */
    public function test_campos_sensibles_estan_ocultos()
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);

        $array = $user->toArray();

        $this->assertArrayNotHasKey('password', $array);
        $this->assertArrayNotHasKey('remember_token', $array);
    }
}

