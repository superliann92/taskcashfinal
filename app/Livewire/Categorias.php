<?php

namespace App\Livewire;

use App\Models\Categoria;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;

#[Layout('components.layouts.app')]
class Categorias extends Component
{
    #[Locked]
    public ?int $id_categoria = null;

    public string $nombre = '';
    public string $tipo_movimiento = 'GASTO';
    public string $descripcion = '';
    public bool $estado = true;
    public bool $editando = false;
    public string $buscar = '';

    private function usuarioId(): int
    {
        $id = Auth::user()?->id_usuario;

        abort_if(!$id, 403, 'Usuario no vinculado.');

        return (int) $id;
    }

    private function obtenerCategoria(int $id): Categoria
    {
        return Categoria::where('id_usuario', $this->usuarioId())
            ->findOrFail($id);
    }

    public function guardar()
    {
        $usuarioId = $this->usuarioId();

        $categoria = $this->id_categoria
            ? $this->obtenerCategoria($this->id_categoria)
            : null;

        $this->nombre = trim($this->nombre);
        $this->descripcion = trim($this->descripcion);

        if ($categoria) {
            $this->tipo_movimiento = $categoria->tipo_movimiento;
        }

        $reglaNombre = Rule::unique('categoria', 'nombre')
            ->where('id_usuario', $usuarioId)
            ->where('tipo_movimiento', $this->tipo_movimiento);

        if ($categoria) {
            $reglaNombre->ignore(
                $categoria->id_categoria,
                'id_categoria'
            );
        }

        $datos = $this->validate([
            'nombre' => ['required', 'string', 'max:100', $reglaNombre],
            'tipo_movimiento' => ['required', Rule::in(['INGRESO', 'GASTO'])],
            'descripcion' => ['required', 'string', 'max:255'],
            'estado' => ['boolean'],
        ], [
            'nombre.required' => 'Ingresa el nombre de la categoría.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
            'nombre.unique' => 'Ya tienes una categoría con ese nombre y tipo.',
            'tipo_movimiento.in' => 'Selecciona un tipo válido.',
            'descripcion.required' => 'Ingresa una descripción.',
            'descripcion.max' => 'La descripción no puede superar los 255 caracteres.',
        ]);

        try {
            if ($categoria) {
                $categoria->update($datos);

                session()->flash(
                    'mensaje',
                    'Categoría actualizada correctamente.'
                );
            } else {
                Categoria::create([
                    ...$datos,
                    'id_usuario' => $usuarioId,
                ]);

                session()->flash(
                    'mensaje',
                    'Categoría creada correctamente.'
                );
            }

            $this->limpiar();

        } catch (QueryException $e) {
            report($e);

            session()->flash(
                'error',
                'No fue posible guardar la categoría.'
            );
        }
    }

    public function editar(int $id)
    {
        $categoria = $this->obtenerCategoria($id);

        $this->id_categoria = $categoria->id_categoria;
        $this->nombre = $categoria->nombre;
        $this->tipo_movimiento = $categoria->tipo_movimiento;
        $this->descripcion = $categoria->descripcion ?? '';
        $this->estado = $categoria->estado;
        $this->editando = true;

        $this->resetValidation();
    }

    public function eliminar(int $id)
    {
        $categoria = $this->obtenerCategoria($id);

        try {
            $categoria->delete();

            session()->flash(
                'mensaje',
                'Categoría eliminada correctamente.'
            );

            if ($this->id_categoria === $id) {
                $this->limpiar();
            }

        } catch (QueryException $e) {
            report($e);

            session()->flash(
                'error',
                'No se puede eliminar esta categoría. Puede tener registros asociados. Puedes desactivarla.'
            );
        }
    }

    public function cambiarEstado(int $id)
    {
        $categoria = $this->obtenerCategoria($id);

        try {
            $categoria->update([
                'estado' => !$categoria->estado,
            ]);

            if ($this->id_categoria === $id) {
                $this->estado = $categoria->estado;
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
            'id_categoria',
            'nombre',
            'tipo_movimiento',
            'descripcion',
            'estado',
            'editando',
        ]);

        $this->resetValidation();
    }

    public function render()
    {
        $categorias = Categoria::where(
                'id_usuario',
                $this->usuarioId()
            )
            ->when($this->buscar !== '', function ($query) {
                $query->where(
                    'nombre',
                    'like',
                    '%' . $this->buscar . '%'
                );
            })
            ->orderBy('tipo_movimiento')
            ->orderBy('nombre')
            ->get();

        return view('livewire.categorias', [
            'categorias' => $categorias,
        ]);
    }
}
