<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'name',
        'email',
        'password',
        'telefono',
        'direccion',
        'tipo_usuario',
        'estado',
        'ultima_conexion',
        'foto_perfil',
        'online'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'ultima_conexion' => 'datetime',
        'estado' => 'boolean',
        'online' => 'boolean',
    ];

    // Scope para usuarios activos
    public function scopeActivos($query)
    {
        return $query->where('estado', 1);
    }

    // Scope por tipo de usuario
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo_usuario', $tipo);
    }

    // Relaciones
    public function productos()
    {
        return $this->hasMany(Producto::class, 'vendedor_id');
    }

    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'comprador_id');
    }

    // Métodos de verificación
    public function esAdmin()
    {
        return $this->tipo_usuario === 'admin';
    }

    public function esVendedor()
    {
        return $this->tipo_usuario === 'vendedor';
    }

    public function esComprador()
    {
        return $this->tipo_usuario === 'comprador';
    }

    public function estaActivo()
    {
        return $this->estado === 1;
    }
}