
<!DOCTYPE html>
<html lang="es">
    <head>
        @include('partials.head')
    </head>

    <body class="min-h-screen bg-white antialiased">

        <div class="grid min-h-svh lg:grid-cols-2">

            <!-- COLUMNA IZQUIERDA: FORMULARIO -->
            <main class="flex items-center justify-center bg-white px-6 py-10 sm:px-12">

                <div class="w-full max-w-md">

                    <!-- Logo original TaskCash -->
                    <a href="{{ route('home') }}"
                       class="mb-6 flex justify-center"
                       wire:navigate>

                        <img
                            src="{{ asset('images/taskcash-logo.jpeg') }}"
                            alt="TaskCash"
                            class="h-auto w-full max-w-[320px] object-contain"
                        />

                    </a>

                    <!-- Formulario de autenticación -->
                    {{ $slot }}

                    <!-- Pie de página -->
                    <div class="mt-10 text-center text-xs text-slate-400">
                        &copy; {{ date('Y') }} TaskCash.
                        Todos los derechos reservados.
                    </div>

                </div>

            </main>

            <!-- COLUMNA DERECHA: IDENTIDAD VISUAL -->
            <aside class="relative hidden overflow-hidden bg-[#102633] lg:flex lg:items-center lg:justify-center">

                <!-- Elementos decorativos -->
                <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full bg-[#009B77]/10"></div>

                <div class="absolute -bottom-40 -left-40 h-[450px] w-[450px] rounded-full bg-[#009B77]/10"></div>

                <div class="relative z-10 w-full max-w-xl px-12 text-center">

                    <!-- Ilustración financiera -->
                    <div class="mx-auto mb-12 max-w-sm rounded-3xl border border-white/10 bg-white/5 p-8">

                        <div class="mb-8 flex items-center justify-between">

                            <div class="text-left">
                                <p class="text-sm text-emerald-200">
                                    Bienestar financiero
                                </p>

                                <p class="mt-1 text-2xl font-bold text-white">
                                    Tu futuro
                                </p>
                            </div>

                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#009B77]">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="2"
                                     class="h-7 w-7 text-white">

                                    <path d="M3 17l6-6 4 4 8-8"/>
                                    <path d="M15 7h6v6"/>

                                </svg>

                            </div>

                        </div>

                        <!-- Gráfica decorativa -->
                        <div class="flex h-40 items-end justify-between gap-3">

                            <div class="h-[25%] flex-1 rounded-t-lg bg-emerald-500/30"></div>

                            <div class="h-[45%] flex-1 rounded-t-lg bg-emerald-500/40"></div>

                            <div class="h-[35%] flex-1 rounded-t-lg bg-emerald-500/50"></div>

                            <div class="h-[65%] flex-1 rounded-t-lg bg-emerald-500/60"></div>

                            <div class="h-[55%] flex-1 rounded-t-lg bg-emerald-500/80"></div>

                            <div class="h-[90%] flex-1 rounded-t-lg bg-[#009B77]"></div>

                        </div>

                        <div class="mt-4 border-t border-white/10 pt-4 text-sm text-emerald-200">
                            Cada decisión cuenta
                        </div>

                    </div>

                    <!-- Mensaje principal -->
                    <h2 class="text-4xl font-bold leading-tight text-white">
                        Toma el control
                        <br>
                        de tus <span class="text-emerald-400">finanzas.</span>
                    </h2>

                    <p class="mx-auto mt-6 max-w-md text-lg leading-relaxed text-slate-300">
                        Organiza tus ingresos, controla tus gastos
                        y construye un mejor futuro financiero.
                    </p>

                    <div class="mx-auto mt-8 h-1 w-16 rounded-full bg-[#009B77]"></div>

                    <p class="mt-8 text-sm font-medium tracking-widest text-emerald-300">
                        TU DINERO, TUS METAS, TU FUTURO.
                    </p>

                </div>

            </aside>

        </div>

        @fluxScripts

    </body>
</html>
