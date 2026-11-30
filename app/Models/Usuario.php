<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuario';

    protected $primaryKey = 'id_usuario';

    public $timestamps = false;

    protected $casts = [
        'estado' => 'bool',
        'fecha_registro' => 'datetime'
    ];

    protected $fillable = [
        'nombre',
        'apellido',
        'correo',
        'telefono',
        'password_hash',
        'rol',
        'estado',
        'fecha_registro'
    ];

    protected $hidden = [
        'password_hash'
    ];

    public function categorias()
    {
        return $this->hasMany(
            Categoria::class,
            'id_usuario',
            'id_usuario'
        );
    }

    public function movimientos()
    {
        return $this->hasMany(
            Movimiento::class,
            'id_usuario',
            'id_usuario'
        );
    }

    public function cuenta()
    {
        return $this->hasOne(
            User::class,
            'id_usuario',
            'id_usuario'
        );
    }
}

