<?php

namespace App\Livewire;

use App\Models\Movimiento;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Dashboard extends Component
{
    public function render()
    {
        $usuario = Auth::user();

        $usuarioId = $usuario->id_usuario;

        abort_unless($usuarioId, 403);

        // Movimientos activos del usuario autenticado

        $consulta = Movimiento::where('id_usuario', $usuarioId)
            ->where('estado', 1);

        // Total de ingresos

        $ingresos = (clone $consulta)
            ->whereHas('categoria', function ($query) {
                $query->where('tipo_movimiento', 'INGRESO');
            })
            ->sum('valor');

        // Total de gastos

        $gastos = (clone $consulta)
            ->whereHas('categoria', function ($query) {
                $query->where('tipo_movimiento', 'GASTO');
            })
            ->sum('valor');

        // Saldo actual

        $balance = bcsub(
            (string) $ingresos,
            (string) $gastos,
            2
        );

        // Cinco transacciones recientes

        $recientes = (clone $consulta)
            ->with('categoria')
            ->orderByDesc('fecha')
            ->orderByDesc('id_movimiento')
            ->limit(5)
            ->get();

        // Actividad de los últimos siete días

        $inicio = today()->subDays(6);
        $fin = today();

        $actividad = (clone $consulta)
            ->with('categoria')
            ->whereBetween('fecha', [
                $inicio->toDateString(),
                $fin->toDateString()
            ])
            ->get();

        $dias = [];

        for ($i = 0; $i < 7; $i++) {

            $fecha = $inicio->copy()->addDays($i);

            $movimientosDia = $actividad->filter(
                fn ($movimiento) =>
                    $movimiento->fecha->toDateString()
                    === $fecha->toDateString()
            );

            $dias[] = [
                'fecha' => $fecha->format('d/m'),

                'ingresos' => $movimientosDia
                    ->filter(fn ($m) =>
                        $m->categoria?->tipo_movimiento === 'INGRESO'
                    )
                    ->sum('valor'),

                'gastos' => $movimientosDia
                    ->filter(fn ($m) =>
                        $m->categoria?->tipo_movimiento === 'GASTO'
                    )
                    ->sum('valor'),
            ];
        }

        $maximo = max(
            1,
            max(array_column($dias, 'ingresos')),
            max(array_column($dias, 'gastos'))
        );

        return view('livewire.dashboard', [
            'usuario' => $usuario,
            'ingresos' => $ingresos,
            'gastos' => $gastos,
            'balance' => $balance,
            'recientes' => $recientes,
            'dias' => $dias,
            'maximo' => $maximo,
        ]);
    }
}
