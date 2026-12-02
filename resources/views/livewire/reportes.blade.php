
<div class="min-h-screen bg-[#F5F9FC] p-4 md:p-8">

    {{-- Encabezado --}}
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-[#102633]">
            Reportes financieros
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Consulta y analiza tus movimientos financieros.
        </p>
    </div>

    {{-- Filtros --}}
    <div class="mb-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        <form wire:submit="generarReporte">

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- Fecha inicial --}}
                <div>
                    <label for="fechaInicio"
                        class="mb-2 block text-sm font-medium text-slate-600">
                        Fecha inicial
                    </label>

                    <input
                        id="fechaInicio"
                        type="date"
                        wire:model="fechaInicio"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:border-[#009B77] focus:outline-none focus:ring-1 focus:ring-[#009B77]"
                    >

                    @error('fechaInicio')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Fecha final --}}
                <div>
                    <label for="fechaFin"
                        class="mb-2 block text-sm font-medium text-slate-600">
                        Fecha final
                    </label>

                    <input
                        id="fechaFin"
                        type="date"
                        wire:model="fechaFin"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:border-[#009B77] focus:outline-none focus:ring-1 focus:ring-[#009B77]"
                    >

                    @error('fechaFin')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Tipo de movimiento --}}
                <div>
                    <label for="tipo"
                        class="mb-2 block text-sm font-medium text-slate-600">
                        Tipo
                    </label>

                    <select
                        id="tipo"
                        wire:model.live="tipo"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:border-[#009B77] focus:outline-none"
                    >
                        <option value="">Todos</option>
                        <option value="INGRESO">Ingresos</option>
                        <option value="GASTO">Gastos</option>
                    </select>

                    @error('tipo')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Categoria --}}
                <div>
                    <label for="categoria"
                        class="mb-2 block text-sm font-medium text-slate-600">
                        Categoría
                    </label>

                    <select
                        id="categoria"
                        wire:model="categoria"
                        wire:key="categorias-{{ $tipo }}"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:border-[#009B77] focus:outline-none"
                    >
                        <option value="">Todas</option>

                        @foreach ($categorias as $item)
                            <option value="{{ $item->id_categoria }}">
                                {{ $item->nombre }}
                                {{ !$item->estado ? '(Inactiva)' : '' }}
                            </option>
                        @endforeach
                    </select>

                    @error('categoria')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>

            {{-- Botones de filtros --}}
            <div class="mt-5 flex flex-wrap gap-3">

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="generarReporte"
                    class="rounded-lg bg-[#009B77] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#008466] disabled:opacity-50"
                >
                    <span wire:loading.remove wire:target="generarReporte">
                        Generar reporte
                    </span>

                    <span wire:loading wire:target="generarReporte">
                        Generando...
                    </span>
                </button>

                <button
                    type="button"
                    wire:click="limpiarFiltros"
                    class="rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm text-slate-600 transition hover:bg-slate-50"
                >
                    Limpiar filtros
                </button>

            </div>

        </form>

    </div>

    {{-- Tarjetas de resumen --}}
    <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">

        {{-- Total ingresos --}}
        <div class="rounded-xl bg-[#E1F5EC] p-5">
            <p class="text-sm font-medium text-[#00866A]">
                Total ingresos
            </p>

            <h2 class="mt-2 break-words text-2xl font-bold text-[#00866A]">
                $ {{ number_format((float) $ingresos, 2, ',', '.') }}
            </h2>
        </div>

        {{-- Total gastos --}}
        <div class="rounded-xl bg-[#FCE7EC] p-5">
            <p class="text-sm font-medium text-[#BE3455]">
                Total gastos
            </p>

            <h2 class="mt-2 break-words text-2xl font-bold text-[#BE3455]">
                $ {{ number_format((float) $gastos, 2, ',', '.') }}
            </h2>
        </div>

        {{-- Balance --}}
        <div class="rounded-xl bg-[#E3EEFF] p-5">
            <p class="text-sm font-medium text-[#2563EB]">
                Balance
            </p>

            <h2 @class([
                'mt-2 break-words text-2xl font-bold',
                'text-[#2563EB]' => $balance >= 0,
                'text-[#BE3455]' => $balance < 0,
            ])>
                {{ $balance < 0 ? '-' : '' }}$
                {{ number_format(abs((float) $balance), 2, ',', '.') }}
            </h2>
        </div>

    </div>

    {{-- Tabla de movimientos --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        {{-- Encabezado de la tabla --}}
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

            <div>
                <h2 class="text-lg font-bold text-[#102633]">
                    Detalle de movimientos
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    {{ $cantidad }} movimientos encontrados
                </p>

                <p class="mt-1 text-xs text-slate-500">
                    Periodo:
                    {{ \Carbon\Carbon::parse($filtros['fechaInicio'])->format('d/m/Y') }}
                    al
                    {{ \Carbon\Carbon::parse($filtros['fechaFin'])->format('d/m/Y') }}
                </p>
            </div>

            <button
                type="button"
                wire:click="exportarPdf"
                wire:loading.attr="disabled"
                wire:target="exportarPdf"
                class="rounded-lg bg-[#009B77] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#008466] disabled:opacity-50"
            >
                <span wire:loading.remove wire:target="exportarPdf">
                    Exportar PDF
                </span>

                <span wire:loading wire:target="exportarPdf">
                    Exportando...
                </span>
            </button>

        </div>

        {{-- Contenido de la tabla --}}
        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-[#F5F9FC] text-slate-600">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">
                            Fecha
                        </th>

                        <th class="px-4 py-3 font-semibold">
                            Concepto
                        </th>

                        <th class="px-4 py-3 font-semibold">
                            Categoría
                        </th>

                        <th class="px-4 py-3 font-semibold">
                            Tipo
                        </th>

                        <th class="px-4 py-3 text-right font-semibold">
                            Valor
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">

                    @forelse ($movimientos as $movimiento)

                        <tr
                            wire:key="reporte-{{ $movimiento->id_movimiento }}"
                            class="text-slate-700 transition hover:bg-slate-50"
                        >

                            <td class="whitespace-nowrap px-4 py-3">
                                {{ $movimiento->fecha->format('d/m/Y') }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $movimiento->concepto }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $movimiento->categoria->nombre }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $movimiento->categoria->tipo_movimiento === 'INGRESO' ? 'Ingreso' : 'Gasto' }}
                            </td>

                            <td @class([
                                'whitespace-nowrap px-4 py-3 text-right font-medium',
                                'text-[#009B77]' => $movimiento->categoria->tipo_movimiento === 'INGRESO',
                                'text-[#BE3455]' => $movimiento->categoria->tipo_movimiento === 'GASTO',
                            ])>
                                $ {{ number_format((float) $movimiento->valor, 2, ',', '.') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center">

                                <p class="font-medium text-slate-600">
                                    No se encontraron movimientos.
                                </p>

                                <p class="mt-2 text-sm text-slate-400">
                                    Intenta seleccionar otro rango de fechas
                                    o modificar los filtros.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- Pie del modulo --}}
    <div class="mt-8 text-center text-xs text-slate-400">
        TaskCash — Tu dinero, tus metas, tu futuro.
    </div>

</div>
