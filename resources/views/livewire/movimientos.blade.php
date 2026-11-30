
<div class="space-y-6">

    <div>
        <flux:heading size="xl">
            Movimientos financieros
        </flux:heading>

        <flux:subheading>
            Administra tus ingresos y gastos personales.
        </flux:subheading>
    </div>

    @if (session()->has('mensaje'))
        <div class="rounded-lg bg-green-100 p-4 text-green-800">
            {{ session('mensaje') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="rounded-lg bg-red-100 p-4 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    {{-- Resumen financiero --}}

    <div class="grid gap-4 md:grid-cols-3">

        <div class="rounded-xl border border-green-300 p-5">
            <p class="text-sm text-green-600">
                Total ingresos
            </p>

            <p class="mt-2 text-2xl font-bold text-green-600">
                ${{ number_format($ingresos, 2, ',', '.') }}
            </p>
        </div>

        <div class="rounded-xl border border-red-300 p-5">
            <p class="text-sm text-red-600">
                Total gastos
            </p>

            <p class="mt-2 text-2xl font-bold text-red-600">
                ${{ number_format($gastos, 2, ',', '.') }}
            </p>
        </div>

        <div class="rounded-xl border border-blue-300 p-5">
            <p class="text-sm text-blue-600">
                Balance disponible
            </p>

            <p class="mt-2 text-2xl font-bold
                {{ $balance < 0 ? 'text-red-600' : 'text-blue-600' }}">
                ${{ number_format($balance, 2, ',', '.') }}
            </p>
        </div>

    </div>

    {{-- Formulario --}}

    <div class="rounded-xl border border-zinc-200 p-6
                dark:border-zinc-700">

        <flux:heading size="lg">
            {{ $editando ? 'Editar movimiento' : 'Nuevo movimiento' }}
        </flux:heading>

        <form wire:submit="guardar" class="mt-5 space-y-4">

            <flux:input
                wire:model="concepto"
                label="Concepto"
                placeholder="Ej. Factura de energía"
                maxlength="255"
                required
            />

            <flux:select
                wire:model="id_categoria"
                label="Categoría"
                required
            >
                <flux:select.option value="">
                    Selecciona una categoría
                </flux:select.option>

                @foreach ($categorias as $categoria)

                    <flux:select.option
                        value="{{ $categoria->id_categoria }}"
                    >
                        {{ $categoria->nombre }}
                        — {{ $categoria->tipo_movimiento }}
                        {{ !$categoria->estado ? '(Inactiva)' : '' }}
                    </flux:select.option>

                @endforeach

            </flux:select>

            <div class="grid gap-4 md:grid-cols-2">

                <flux:input
                    wire:model="valor"
                    type="number"
                    label="Valor"
                    placeholder="0.00"
                    min="0.01"
                    max="9999999999.99"
                    step="0.01"
                    required
                />

                <flux:input
                    wire:model="fecha"
                    type="date"
                    label="Fecha del movimiento"
                    required
                />

            </div>

            <flux:textarea
                wire:model="descripcion"
                label="Descripción"
                placeholder="Describe el movimiento"
                maxlength="255"
                rows="3"
                required
            />

            <flux:checkbox
                wire:model="estado"
                label="Movimiento activo"
            />

            <div class="flex flex-wrap gap-2">

                <flux:button
                    type="submit"
                    variant="primary"
                    wire:loading.attr="disabled"
                    wire:target="guardar"
                >
                    {{ $editando ? 'Actualizar movimiento' : 'Guardar movimiento' }}
                </flux:button>

                @if ($editando)

                    <flux:button
                        type="button"
                        wire:click="limpiar"
                    >
                        Cancelar
                    </flux:button>

                @endif

            </div>

        </form>

    </div>

    {{-- Listado --}}

    <div class="rounded-xl border border-zinc-200 p-6
                dark:border-zinc-700">

        <flux:heading size="lg">
            Mis movimientos
        </flux:heading>

        <div class="my-4 grid gap-4 md:grid-cols-2">

            <flux:input
                wire:model.live.debounce.300ms="buscar"
                icon="magnifying-glass"
                placeholder="Buscar movimiento..."
            />

            <flux:select wire:model.live="filtroTipo">

                <flux:select.option value="">
                    Todos los movimientos
                </flux:select.option>

                <flux:select.option value="INGRESO">
                    Ingresos
                </flux:select.option>

                <flux:select.option value="GASTO">
                    Gastos
                </flux:select.option>

            </flux:select>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="border-b border-zinc-200
                              dark:border-zinc-700">

                    <tr>
                        <th class="p-3">Fecha</th>
                        <th class="p-3">Concepto</th>
                        <th class="p-3">Categoría</th>
                        <th class="p-3">Tipo</th>
                        <th class="p-3">Valor</th>
                        <th class="p-3">Descripción</th>
                        <th class="p-3">Estado</th>
                        <th class="p-3">Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($movimientos as $movimiento)

                        <tr
                            wire:key="movimiento-{{ $movimiento->id_movimiento }}"
                            class="border-b border-zinc-200
                                   dark:border-zinc-700"
                        >

                            <td class="p-3 whitespace-nowrap">
                                {{ $movimiento->fecha->format('d/m/Y') }}
                            </td>

                            <td class="p-3 font-medium">
                                {{ $movimiento->concepto }}
                            </td>

                            <td class="p-3">
                                {{ $movimiento->categoria->nombre }}
                            </td>

                            <td class="p-3">

                                <flux:badge
                                    :color="$movimiento->categoria->tipo_movimiento === 'INGRESO' ? 'green' : 'red'"
                                >
                                    {{ $movimiento->categoria->tipo_movimiento }}
                                </flux:badge>

                            </td>

                            <td class="p-3 whitespace-nowrap font-medium
                                {{ $movimiento->categoria->tipo_movimiento === 'INGRESO' ? 'text-green-600' : 'text-red-600' }}">

                                {{ $movimiento->categoria->tipo_movimiento === 'INGRESO' ? '+' : '-' }}${{ number_format($movimiento->valor, 2, ',', '.') }}

                            </td>

                            <td class="p-3">
                                {{ $movimiento->descripcion }}
                            </td>

                            <td class="p-3">

                                <flux:badge
                                    :color="$movimiento->estado ? 'green' : 'zinc'"
                                >
                                    {{ $movimiento->estado ? 'Activo' : 'Inactivo' }}
                                </flux:badge>

                            </td>

                            <td class="p-3">

                                <div class="flex flex-wrap gap-2">

                                    <flux:button
                                        size="sm"
                                        wire:click="editar({{ $movimiento->id_movimiento }})"
                                    >
                                        Editar
                                    </flux:button>

                                    <flux:button
                                        size="sm"
                                        wire:click="cambiarEstado({{ $movimiento->id_movimiento }})"
                                    >
                                        {{ $movimiento->estado ? 'Desactivar' : 'Activar' }}
                                    </flux:button>

                                    <flux:button
                                        size="sm"
                                        variant="danger"
                                        wire:click="eliminar({{ $movimiento->id_movimiento }})"
                                        wire:confirm="¿Estás seguro de eliminar este movimiento?"
                                    >
                                        Eliminar
                                    </flux:button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="p-6 text-center">
                                No se encontraron movimientos.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
