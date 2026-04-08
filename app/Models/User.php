<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Modelo User - Gestión de usuarios del sistema LAAB
 * 
 * Este modelo representa a los usuarios del sistema de gestión de laboratorio.
 * Extiende de Authenticatable para manejar autenticación y utiliza el trait HasRoles
 * de Spatie para gestión de roles y permisos.
 * 
 * @author Sistema LAAB
 * @version 1.0
 * @since 2024
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function setEmailAttribute(string $value): void
    {
        $this->attributes['email'] = strtolower(trim($value));
    }

    public function setNameAttribute(string $value): void
    {
        $this->attributes['name'] = self::normalizeName($value);
    }

    public static function normalizeName(?string $name): string
    {
        $name = trim((string) $name);

        return trim(preg_replace('/\s+/u', ' ', $name));
    }

    /**
     * Relación muchos a muchos con subjects (asignaturas).
     * 
     * Un usuario puede estar asociado a múltiples materias/asignaturas
     * y una materia puede tener múltiples usuarios asignados.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'subject_user');
    }
}
