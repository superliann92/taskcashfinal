<?php

namespace App\Livewire;

use App\Models\Movimiento;
use App\Models\Categoria;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;

#[Layout('components.layouts.app')]
class Movimientos extends Component
{
    #[Locked]
    public ?int $id_movimiento = null;

    public string $id_categoria = '';
    public string $concepto = '';
    public string $valor = '';
    public string $fecha = '';
    public string $descripcion = '';
    public bool $estado = true;
    public bool $editando = false;

    public string $buscar = '';
    public string $filtroTipo = '';

    public function mount()
    {
        $this->fecha = now()->toDateString();
    }

    private function usuarioId(): int
    {
        $id = Auth::user()?->id_usuario;

        abort_if(!$id, 403, 'Usuario no vinculado.');

        return (int) $id;
    }

    private function obtenerMovimiento(int $id): Movimiento
    {
        return Movimiento::where('id_usuario', $this->usuarioId())
            ->findOrFail($id);
    }

    private function tienePago(int $id): bool
    {
        return DB::table('pago')
            ->where('id_movimiento', $id)
            ->exists();
    }

    public function guardar()
    {
        $usuarioId = $this->usuarioId();

        $movimiento = $this->id_movimiento
            ? $this->obtenerMovimiento($this->id_movimiento)
            : null;

        $this->concepto = trim($this->concepto);
        $this->descripcion = trim($this->descripcion);

        $categoriaActual = $movimiento?->id_categoria;

        $datos = $this->validate([
            'id_categoria' => [
                'required',
                'integer',
                Rule::exists('categoria', 'id_categoria')
                    ->where(function ($query) use ($usuarioId, $categoriaActual) {
                        $query->where('id_usuario', $usuarioId)
                            ->where(function ($q) use ($categoriaActual) {
                                $q->where('estado', 1);

                                if ($categoriaActual !== null) {
                                    $q->orWhere('id_categoria', $categoriaActual);
                                }
                            });
                    }),
            ],
            'concepto' => ['required', 'string', 'max:255'],
            'valor' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0.01',
                'max:9999999999.99',
            ],
            'fecha' => ['required', 'date_format:Y-m-d'],
            'descripcion' => ['required', 'string', 'max:255'],
            'estado' => ['boolean'],
        ], [
            'id_categoria.required' => 'Selecciona una categoría.',
            'id_categoria.exists' => 'Selecciona una categoría válida.',
            'concepto.required' => 'Ingresa el concepto.',
            'concepto.max' => 'Máximo 255 caracteres.',
            'valor.required' => 'Ingresa el valor.',
            'valor.numeric' => 'El valor debe ser numérico.',
            'valor.min' => 'El valor debe ser mayor que cero.',
            'valor.max' => 'El valor supera el límite permitido.',
            'valor.decimal' => 'Utiliza máximo dos decimales.',
            'fecha.required' => 'Selecciona una fecha.',
            'fecha.date_format' => 'La fecha no es válida.',
            'descripcion.required' => 'Ingresa una descripción.',
            'descripcion.max' => 'Máximo 255 caracteres.',
        ]);

        try {
            if ($movimiento) {

                if ($movimiento->id_recurrencia !== null &&
                    (int) $datos['id_categoria'] !== $movimiento->id_categoria) {

                    session()->flash(
                        'error',
                        'No puedes cambiar la categoría de un movimiento recurrente.'
                    );

                    return;
                }

                $movimiento->update($datos);

                session()->flash(
                    'mensaje',
                    'Movimiento actualizado correctamente.'
                );

            } else {

                Movimiento::create([
                    ...$datos,
                    'id_usuario' => $usuarioId,
                    'id_recurrencia' => null,
                    'fecha_programada' => null,
                    'fecha_registro' => now(),
                ]);

                session()->flash(
                    'mensaje',
                    'Movimiento registrado correctamente.'
                );
            }

            $this->limpiar();

        } catch (QueryException $e) {
            report($e);

            session()->flash(
                'error',
                'No fue posible guardar el movimiento. Verifica sus datos y si está asociado a un pago.'
            );
        }
    }

    public function editar(int $id)
    {
        $movimiento = $this->obtenerMovimiento($id);

        $this->id_movimiento = $movimiento->id_movimiento;
        $this->id_categoria = (string) $movimiento->id_categoria;
        $this->concepto = $movimiento->concepto;
        $this->valor = (string) $movimiento->valor;
        $this->fecha = $movimiento->fecha->format('Y-m-d');
        $this->descripcion = $movimiento->descripcion ?? '';
        $this->estado = $movimiento->estado;
        $this->editando = true;

        $this->resetValidation();
    }

    public function eliminar(int $id)
    {
        $movimiento = $this->obtenerMovimiento($id);

        if ($this->tienePago($id)) {
            session()->flash(
                'error',
                'No puedes eliminar un movimiento asociado a un pago.'
            );

            return;
        }

        if ($movimiento->id_recurrencia !== null) {
            session()->flash(
                'error',
                'No puedes eliminar un movimiento recurrente desde este módulo.'
            );

            return;
        }

        try {
            $movimiento->delete();

            if ($this->id_movimiento === $id) {
                $this->limpiar();
            }

            session()->flash(
                'mensaje',
                'Movimiento eliminado correctamente.'
            );

        } catch (QueryException $e) {
            report($e);

            session()->flash(
                'error',
                'El movimiento tiene registros asociados y no puede eliminarse.'
            );
        }
    }

    public function cambiarEstado(int $id)
    {
        $movimiento = $this->obtenerMovimiento($id);

        if ($this->tienePago($id)) {
            session()->flash(
                'error',
                'No puedes cambiar el estado de un movimiento asociado a un pago.'
            );

            return;
        }

        try {
            $movimiento->update([
                'estado' => !$movimiento->estado,
            ]);

            if ($this->id_movimiento === $id) {
                $this->estado = $movimiento->estado;
            }

            session()->flash(
                'mensaje',
                'Estado actualizado correctamente.'
            );

        } catch (QueryException $e) {
            report($e);

            session()->flash(
                'error',
                'No fue posible cambiar el estado.'
            );
        }
    }

    public function limpiar()
    {
        $this->reset([
            'id_movimiento',
            'id_categoria',
            'concepto',
            'valor',
            'descripcion',
            'estado',
            'editando',
        ]);

        $this->fecha = now()->toDateString();

        $this->resetValidation();
    }

    public function render()
    {
        $usuarioId = $this->usuarioId();

        $categoriaActual = $this->id_movimiento
            ? $this->obtenerMovimiento($this->id_movimiento)->id_categoria
            : null;

        $categorias = Categoria::where('id_usuario', $usuarioId)
            ->where(function ($query) use ($categoriaActual) {
                $query->where('estado', 1);

                if ($categoriaActual !== null) {
                    $query->orWhere('id_categoria', $categoriaActual);
                }
            })
            ->orderBy('tipo_movimiento')
            ->orderBy('nombre')
            ->get();

        $consulta = Movimiento::where('id_usuario', $usuarioId);

        $movimientos = (clone $consulta)
            ->with('categoria')
            ->when($this->buscar !== '', function ($query) {
                $query->where(
                    'concepto',
                    'like',
                    '%' . $this->buscar . '%'
                );
            })
            ->when($this->filtroTipo !== '', function ($query) {
                $query->whereHas('categoria', function ($q) {
                    $q->where('tipo_movimiento', $this->filtroTipo);
                });
            })
            ->orderByDesc('fecha')
            ->orderByDesc('id_movimiento')
            ->get();

        $ingresos = (clone $consulta)
            ->where('estado', 1)
            ->whereHas('categoria', function ($query) {
                $query->where('tipo_movimiento', 'INGRESO');
            })
            ->sum('valor');

        $gastos = (clone $consulta)
            ->where('estado', 1)
            ->whereHas('categoria', function ($query) {
                $query->where('tipo_movimiento', 'GASTO');
            })
            ->sum('valor');

        $balance = bcsub(
            (string) $ingresos,
            (string) $gastos,
            2
        );

        return view('livewire.movimientos', [
            'categorias' => $categorias,
            'movimientos' => $movimientos,
            'ingresos' => $ingresos,
            'gastos' => $gastos,
            'balance' => $balance,
        ]);
    }
}
