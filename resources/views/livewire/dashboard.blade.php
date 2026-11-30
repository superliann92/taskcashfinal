
<div class="flex w-full flex-col gap-6">

    {{-- Encabezado --}}

    <div class="flex flex-wrap items-center justify-between gap-4">

        <div>
            <h1 class="text-3xl font-bold text-[#102633]">
                ¡Hola, {{ $usuario->name }}!
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Bienvenido a TaskCash. Controla tus finanzas
                y alcanza tus metas.
            </p>
        </div>

        <a href="{{ route('movimientos') }}"
            wire:navigate
            class="inline-flex items-center gap-2 rounded-xl
                   bg-[#009B77] px-5 py-3 text-sm font-semibold
                   text-white transition hover:bg-[#007D60]">

            <flux:icon.plus class="size-5" />

            Nueva transacción

        </a>

    </div>

    {{-- Tarjetas financieras --}}

    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

        
{{-- Saldo actual --}}

<div @class([
    'rounded-2xl border p-6 shadow-sm',
    'border-emerald-100 bg-[#E0F5EC]' => $balance >= 0,
    'border-rose-100 bg-[#FCE8ED]' => $balance < 0,
])>

    <div class="flex items-center justify-between">

        <span class="font-medium text-slate-600">
            Saldo actual
        </span>

        <div @class([
            'rounded-xl p-3 text-white',
            'bg-[#009B77]' => $balance >= 0,
            'bg-[#EF476F]' => $balance < 0,
        ])>

            <flux:icon.wallet class="size-6" />

        </div>

    </div>

    <p @class([
        'mt-5 text-2xl font-bold',
        'text-[#007D60]' => $balance >= 0,
        'text-[#D94365]' => $balance < 0,
    ])>
        {{ $balance < 0 ? '-' : '' }}${{ number_format(abs($balance), 2, ',', '.') }}
    </p>

    <p class="mt-2 text-xs text-slate-500">

        @if ($balance < 0)
            Tus gastos superan tus ingresos
        @elseif ($balance > 0)
            Tus ingresos superan tus gastos
        @else
            Tu saldo está en cero
        @endif

    </p>

</div>

        {{-- Ingresos --}}

        <div class="rounded-2xl border border-blue-100
                    bg-[#E4F2FF] p-6 shadow-sm">

            <div class="flex items-center justify-between">

                <span class="font-medium text-slate-600">
                    Total ingresos
                </span>

                <div class="rounded-xl bg-[#3498DB] p-3 text-white">
                    <flux:icon.arrow-trending-up class="size-6" />
                </div>

            </div>

            <p class="mt-5 text-2xl font-bold text-[#247BB5]">
                ${{ number_format($ingresos, 2, ',', '.') }}
            </p>

            <p class="mt-2 text-xs text-slate-500">
                Ingresos registrados y activos
            </p>

        </div>

        {{-- Gastos --}}

        <div class="rounded-2xl border border-rose-100
                    bg-[#FCE8ED] p-6 shadow-sm">

            <div class="flex items-center justify-between">

                <span class="font-medium text-slate-600">
                    Total gastos
                </span>

                <div class="rounded-xl bg-[#EF476F] p-3 text-white">
                    <flux:icon.arrow-trending-down class="size-6" />
                </div>

            </div>

            <p class="mt-5 text-2xl font-bold text-[#D94365]">
                ${{ number_format($gastos, 2, ',', '.') }}
            </p>

            <p class="mt-2 text-xs text-slate-500">
                Gastos registrados y activos
            </p>

        </div>

    </div>

    {{-- Gráfica financiera --}}

    <div class="rounded-2xl border border-slate-200
                bg-white p-6 shadow-sm">

        <h2 class="text-lg font-bold text-[#102633]">
            Actividad financiera
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Ingresos y gastos de los últimos 7 días
        </p>

        <div class="mt-6 flex items-center justify-end gap-5">

            <div class="flex items-center gap-2">
                <span class="size-3 rounded-full bg-[#009B77]"></span>
                <span class="text-xs text-slate-500">Ingresos</span>
            </div>

            <div class="flex items-center gap-2">
                <span class="size-3 rounded-full bg-[#EF476F]"></span>
                <span class="text-xs text-slate-500">Gastos</span>
            </div>

        </div>

        <div class="mt-6 grid grid-cols-7 gap-2 sm:gap-5">

            @foreach ($dias as $dia)

                <div class="flex min-w-0 flex-col items-center gap-3">

                    <div class="flex h-48 w-full items-end
                                justify-center gap-1 border-b
                                border-slate-200 sm:gap-2">

                        <div class="w-1/3 max-w-10 rounded-t-md
                                    bg-[#009B77]"
                            style="height: {{ ($dia['ingresos'] / $maximo) * 100 }}%"
                            title="Ingresos: ${{ number_format($dia['ingresos'], 2, ',', '.') }}">
                        </div>

                        <div class="w-1/3 max-w-10 rounded-t-md
                                    bg-[#EF476F]"
                            style="height: {{ ($dia['gastos'] / $maximo) * 100 }}%"
                            title="Gastos: ${{ number_format($dia['gastos'], 2, ',', '.') }}">
                        </div>

                    </div>

                    <span class="text-xs text-slate-500">
                        {{ $dia['fecha'] }}
                    </span>

                </div>

            @endforeach

        </div>

        @if (collect($dias)->sum('ingresos') == 0 &&
             collect($dias)->sum('gastos') == 0)

            <p class="mt-4 text-center text-sm text-slate-400">
                No tienes movimientos activos durante estos siete días.
            </p>

        @endif

    </div>

    {{-- Transacciones recientes --}}

    <div class="rounded-2xl border border-slate-200
                bg-white p-6 shadow-sm">

        <div class="flex flex-wrap items-center justify-between gap-3">

            <div>

                <h2 class="text-lg font-bold text-[#102633]">
                    Transacciones recientes
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Tus últimos movimientos financieros.
                </p>

            </div>

            <a href="{{ route('movimientos') }}"
                wire:navigate
                class="text-sm font-semibold text-[#007D60]
                       hover:underline">

                Ver todas →

            </a>

        </div>

        <div class="mt-5 divide-y divide-slate-100">

            @forelse ($recientes as $movimiento)

                @php
                    $esIngreso =
                        $movimiento->categoria?->tipo_movimiento
                        === 'INGRESO';
                @endphp

                <div class="flex items-center gap-3 py-4">

                    <div @class([
                        'rounded-xl p-3',
                        'bg-emerald-50 text-[#009B77]' => $esIngreso,
                        'bg-rose-50 text-[#EF476F]' => !$esIngreso,
                    ])>

                        @if ($esIngreso)
                            <flux:icon.arrow-down-left class="size-5" />
                        @else
                            <flux:icon.arrow-up-right class="size-5" />
                        @endif

                    </div>

                    <div class="min-w-0 flex-1">

                        <p class="truncate text-sm font-semibold
                                  text-[#102633]">
                            {{ $movimiento->concepto }}
                        </p>

                        <p class="mt-1 text-xs text-slate-500">

                            {{ $movimiento->categoria?->nombre
                                ?? 'Sin categoría' }}

                            ·

                            {{ $movimiento->fecha->format('d/m/Y') }}

                        </p>

                    </div>

                    <span @class([
                        'whitespace-nowrap text-sm font-bold',
                        'text-[#007D60]' => $esIngreso,
                        'text-[#D94365]' => !$esIngreso,
                    ])>

                        {{ $esIngreso ? '+' : '-' }}
                        ${{ number_format($movimiento->valor, 2, ',', '.') }}

                    </span>

                </div>

            @empty

                <div class="py-10 text-center">

                    <flux:icon.banknotes
                        class="mx-auto size-10 text-slate-300" />

                    <p class="mt-3 text-sm text-slate-500">
                        Aún no tienes transacciones activas.
                    </p>

                    <a href="{{ route('movimientos') }}"
                        wire:navigate
                        class="mt-3 inline-block text-sm
                               font-semibold text-[#007D60]">

                        Registrar mi primera transacción

                    </a>

                </div>

            @endforelse

        </div>

    </div>

    {{-- Mensaje corporativo --}}

    <div class="rounded-2xl bg-[#102633] p-6 text-white">

        <h3 class="text-lg font-semibold">
            Tu dinero, tus metas, tu futuro.
        </h3>

        <p class="mt-2 text-sm text-slate-300">
            Cada movimiento cuenta. Construye hoy
            el futuro financiero que deseas.
        </p>

    </div>

</div>
