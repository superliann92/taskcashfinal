
<div class="space-y-6">

    <div>
        <flux:heading size="xl">
            Categorías
        </flux:heading>

        <flux:subheading>
            Administra las categorías de tus ingresos y gastos.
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

    <div class="rounded-xl border border-zinc-200 p-6
                dark:border-zinc-700">

        <flux:heading size="lg">
            {{ $editando ? 'Editar categoría' : 'Nueva categoría' }}
        </flux:heading>

        <form wire:submit="guardar" class="mt-5 space-y-4">

            <flux:input
                wire:model="nombre"
                label="Nombre"
                placeholder="Ej. Educación"
                maxlength="100"
                required
            />

            <flux:select
                wire:model="tipo_movimiento"
                label="Tipo de movimiento"
                :disabled="$editando"
            >
                <flux:select.option value="INGRESO">
                    Ingreso
                </flux:select.option>

                <flux:select.option value="GASTO">
                    Gasto
                </flux:select.option>
            </flux:select>

            <flux:textarea
                wire:model="descripcion"
                label="Descripción"
                placeholder="Describe la categoría"
                maxlength="255"
                rows="3"
                required
            />

            <flux:checkbox
                wire:model="estado"
                label="Categoría activa"
            />

            <div class="flex flex-wrap gap-2">

                <flux:button
                    type="submit"
                    variant="primary"
                    wire:loading.attr="disabled"
                    wire:target="guardar"
                >
                    {{ $editando ? 'Actualizar categoría' : 'Guardar categoría' }}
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

    <div class="rounded-xl border border-zinc-200 p-6
                dark:border-zinc-700">

        <flux:heading size="lg">
            Mis categorías
        </flux:heading>

        <div class="my-4">
            <flux:input
                wire:model.live.debounce.300ms="buscar"
                icon="magnifying-glass"
                placeholder="Buscar categoría..."
            />
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="border-b border-zinc-200
                              dark:border-zinc-700">
                    <tr>
                        <th class="p-3">Nombre</th>
                        <th class="p-3">Tipo</th>
                        <th class="p-3">Descripción</th>
                        <th class="p-3">Estado</th>
                        <th class="p-3">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($categorias as $categoria)

                        <tr
                            wire:key="categoria-{{ $categoria->id_categoria }}"
                            class="border-b border-zinc-200
                                   dark:border-zinc-700"
                        >

                            <td class="p-3 font-medium">
                                {{ $categoria->nombre }}
                            </td>

                            <td class="p-3">
                                <flux:badge
                                    :color="$categoria->tipo_movimiento === 'INGRESO' ? 'green' : 'red'"
                                >
                                    {{ $categoria->tipo_movimiento }}
                                </flux:badge>
                            </td>

                            <td class="p-3">
                                {{ $categoria->descripcion }}
                            </td>

                            <td class="p-3">
                                <flux:badge
                                    :color="$categoria->estado ? 'green' : 'zinc'"
                                >
                                    {{ $categoria->estado ? 'Activa' : 'Inactiva' }}
                                </flux:badge>
                            </td>

                            <td class="p-3">
                                <div class="flex flex-wrap gap-2">

                                    <flux:button
                                        size="sm"
                                        wire:click="editar({{ $categoria->id_categoria }})"
                                    >
                                        Editar
                                    </flux:button>

                                    <flux:button
                                        size="sm"
                                        wire:click="cambiarEstado({{ $categoria->id_categoria }})"
                                    >
                                        {{ $categoria->estado ? 'Desactivar' : 'Activar' }}
                                    </flux:button>

                                    <flux:button
                                        size="sm"
                                        variant="danger"
                                        wire:click="eliminar({{ $categoria->id_categoria }})"
                                        wire:confirm="¿Estás seguro de eliminar esta categoría?"
                                    >
                                        Eliminar
                                    </flux:button>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="p-6 text-center">
                                No se encontraron categorías.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
