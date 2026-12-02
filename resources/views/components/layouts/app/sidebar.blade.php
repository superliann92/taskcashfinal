<!DOCTYPE html>
<html lang="es">
    <head>
        @include('partials.head')
    </head>

    <body class="taskcash-body min-h-screen">

        <flux:sidebar sticky stashable
            class="taskcash-sidebar dark !bg-[#102633] border-r border-[#102633]">

            <flux:sidebar.toggle
                class="lg:hidden"
                icon="x-mark"
            />

            <a href="{{ route('dashboard') }}"
                class="taskcash-brand mb-5 flex items-center justify-center"
                wire:navigate>
                <x-app-logo />
            </a>

            <flux:navlist variant="outline">

                <flux:navlist.group heading="MENU PRINCIPAL">

                    <flux:navlist.item
                        icon="home"
                        :href="route('dashboard')"
                        :current="request()->routeIs('dashboard')"
                        wire:navigate>
                        Inicio
                    </flux:navlist.item>

                    <flux:navlist.item
                        icon="banknotes"
                        :href="route('movimientos')"
                        :current="request()->routeIs('movimientos')"
                        wire:navigate>
                        Transacciones
                    </flux:navlist.item>

                    <flux:navlist.item
                        icon="tag"
                        :href="route('categorias')"
                        :current="request()->routeIs('categorias')"
                        wire:navigate>
                        Categor&iacute;as
                    </flux:navlist.item>

                </flux:navlist.group>

            </flux:navlist>

            <flux:spacer />
            <flux:navlist.item
    icon="chart-bar"
    :href="route('reportes')"
    :current="request()->routeIs('reportes')"
    wire:navigate>
    Reportes
</flux:navlist.item>

            <flux:navlist variant="outline">

                <flux:navlist.item
                    icon="cog"
                    :href="route('settings.profile')"
                    :current="request()->routeIs('settings.*')"
                    wire:navigate>
                    Configuraci&oacute;n
                </flux:navlist.item>

            </flux:navlist>

            <div class="my-3 border-t border-white/10"></div>

            <flux:dropdown position="bottom" align="start">

                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevrons-up-down"
                />

                <flux:menu class="w-[220px]">

                    <div class="p-3 text-sm">
                        <p class="font-semibold">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="truncate text-xs opacity-70">
                            {{ auth()->user()->email }}
                        </p>
                    </div>

                    <flux:menu.separator />

                    <flux:menu.item
                        :href="route('settings.profile')"
                        icon="cog"
                        wire:navigate>
                        Mi perfil
                    </flux:menu.item>

                    <flux:menu.separator />

                    <form method="POST"
                        action="{{ route('logout') }}"
                        class="w-full">

                        @csrf

                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full">
                            Cerrar sesi&oacute;n
                        </flux:menu.item>

                    </form>

                </flux:menu>

            </flux:dropdown>

            <div class="mt-4 text-center text-xs text-slate-400">
                TaskCash &copy; {{ date('Y') }}
            </div>

        </flux:sidebar>

        <flux:header class="lg:hidden">

            <flux:sidebar.toggle
                icon="bars-2"
                inset="left"
            />

            <flux:spacer />

            <flux:dropdown position="bottom" align="end">

                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>

                    <flux:menu.item
                        :href="route('settings.profile')"
                        icon="cog"
                        wire:navigate>
                        Mi perfil
                    </flux:menu.item>

                    <flux:menu.separator />

                    <form method="POST"
                        action="{{ route('logout') }}">

                        @csrf

                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle">
                            Cerrar sesi&oacute;n
                        </flux:menu.item>

                    </form>

                </flux:menu>

            </flux:dropdown>

        </flux:header>

        {{ $slot }}

        @fluxScripts

    </body>
</html>
