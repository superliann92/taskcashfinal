<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Categoria
 *
 * @property int $id_categoria
 * @property int $id_usuario
 * @property string $nombre
 * @property string $tipo_movimiento
 * @property string|null $descripcion
 * @property bool $estado
 *
 * @property Usuario $usuario
 * @property Collection|Movimiento[] $movimientos
 *
 * @package App\Models
 */
class Categoria extends Model
{
    protected $table = 'categoria';

    protected $primaryKey = 'id_categoria';

    public $timestamps = false;

    protected $casts = [
        'id_usuario' => 'int',
        'estado' => 'bool'
    ];

    protected $fillable = [
        'id_usuario',
        'nombre',
        'tipo_movimiento',
        'descripcion',
        'estado'
    ];

    public function usuario()
    {
        return $this->belongsTo(
            Usuario::class,
            'id_usuario'
        );
    }

    public function movimientos()
    {
        return $this->hasMany(
            Movimiento::class,
            'id_categoria'
        );
    }
}
