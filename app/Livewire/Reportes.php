<?php

namespace App\Livewire;

use App\Models\Movimiento;
use App\Models\Categoria;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Barryvdh\DomPDF\Facade\Pdf;

#[Layout('components.layouts.app')]
class Reportes extends Component
{
    public string $fechaInicio = '';
    public string $fechaFin = '';
    public string $tipo = '';
    public string $categoria = '';

    #[Locked]
    public array $filtrosAplicados = [];

    public function mount()
    {
        $this->limpiarFiltros();
    }

    private function usuarioId(): int
    {
        $id = Auth::user()?->id_usuario;

        abort_if(!$id, 403, 'Usuario no vinculado.');

        return (int) $id;
    }

    public function generarReporte()
    {
        $usuarioId = $this->usuarioId();

        $datos = $this->validate([
            'fechaInicio' => [
                'required',
                'date_format:Y-m-d',
            ],
            'fechaFin' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:fechaInicio',
            ],
            'tipo' => [
                'nullable',
                Rule::in(['INGRESO', 'GASTO']),
            ],
            'categoria' => [
                'nullable',
                'integer',
                Rule::exists('categoria', 'id_categoria')
                    ->where('id_usuario', $usuarioId),
            ],
        ], [
            'fechaInicio.required' =>
                'Selecciona la fecha inicial.',

            'fechaInicio.date_format' =>
                'La fecha inicial no es válida.',

            'fechaFin.required' =>
                'Selecciona la fecha final.',

            'fechaFin.date_format' =>
                'La fecha final no es válida.',

            'fechaFin.after_or_equal' =>
                'La fecha final debe ser igual o posterior a la inicial.',

            'tipo.in' =>
                'Selecciona un tipo de movimiento válido.',

            'categoria.integer' =>
                'Selecciona una categoría válida.',

            'categoria.exists' =>
                'La categoría seleccionada no es válida.',
        ]);

        $this->filtrosAplicados = $datos;
    }

    public function limpiarFiltros()
    {
        $this->fechaInicio = now()
            ->startOfMonth()
            ->toDateString();

        $this->fechaFin = now()
            ->endOfMonth()
            ->toDateString();

        $this->tipo = '';
        $this->categoria = '';

        $this->resetValidation();

        $this->generarReporte();
    }

    public function updatedTipo()
    {
        $this->categoria = '';
    }

    private function obtenerReporte(): array
    {
        $usuarioId = $this->usuarioId();

        $filtros = $this->filtrosAplicados;

        $consulta = Movimiento::query()
            ->where('id_usuario', $usuarioId)
            ->where('estado', 1)
            ->whereBetween('fecha', [
                $filtros['fechaInicio'],
                $filtros['fechaFin'],
            ])
            ->whereHas('categoria', function ($query) use ($usuarioId) {
                $query->where('id_usuario', $usuarioId);
            });

        if (!empty($filtros['tipo'])) {
            $consulta->whereHas('categoria', function ($query) use ($filtros) {
                $query->where(
                    'tipo_movimiento',
                    $filtros['tipo']
                );
            });
        }

        if (!empty($filtros['categoria'])) {
            $consulta->where(
                'id_categoria',
                $filtros['categoria']
            );
        }

        $movimientos = $consulta
            ->with('categoria')
            ->orderBy('fecha')
            ->orderBy('id_movimiento')
            ->get();

        $ingresos = '0.00';
        $gastos = '0.00';

        foreach ($movimientos as $movimiento) {
            if ($movimiento->categoria->tipo_movimiento === 'INGRESO') {
                $ingresos = bcadd(
                    $ingresos,
                    (string) $movimiento->valor,
                    2
                );
            }

            if ($movimiento->categoria->tipo_movimiento === 'GASTO') {
                $gastos = bcadd(
                    $gastos,
                    (string) $movimiento->valor,
                    2
                );
            }
        }

        $balance = bcsub(
            $ingresos,
            $gastos,
            2
        );

        return [
            'movimientos' => $movimientos,
            'ingresos' => $ingresos,
            'gastos' => $gastos,
            'balance' => $balance,
            'cantidad' => $movimientos->count(),
            'filtros' => $filtros,
        ];
    }

    public function exportarPdf()
    {
        $datos = $this->obtenerReporte();

        $datos['usuario'] = Auth::user()->name;
        $datos['fechaGeneracion'] = now()->format('d/m/Y H:i');

        $datos['categoriaSeleccionada'] = !empty($datos['filtros']['categoria'])
            ? Categoria::where('id_usuario', $this->usuarioId())
                ->where('id_categoria', $datos['filtros']['categoria'])
                ->value('nombre')
            : 'Todas';

        $pdf = Pdf::loadView('reportes.pdf', $datos)
            ->setPaper('a4', 'portrait');

        $nombre = 'TaskCash_Reporte_'
            . now()->format('Ymd_His')
            . '.pdf';

        return response()->streamDownload(
            function () use ($pdf) {
                echo $pdf->output();
            },
            $nombre,
            ['Content-Type' => 'application/pdf']
        );
    }

    public function render()
    {
        $categorias = Categoria::where(
            'id_usuario',
            $this->usuarioId()
        )
            ->when($this->tipo !== '', function ($query) {
                $query->where('tipo_movimiento', $this->tipo);
            })
            ->orderBy('nombre')
            ->get();

        return view('livewire.reportes', [
            ...$this->obtenerReporte(),
            'categorias' => $categorias,
        ]);
    }
}
