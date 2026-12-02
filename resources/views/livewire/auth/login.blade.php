
<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {

    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    public function login(): void
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        if (! Auth::attempt([
            'email' => $this->email,
            'password' => $this->password
        ], $this->remember)) {

            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => 'El correo electrónico o la contraseña son incorrectos.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());

        Session::regenerate();

        $this->redirectIntended(
            default: route('dashboard', absolute: false),
            navigate: true
        );
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => "Demasiados intentos. Inténtalo nuevamente en {$seconds} segundos.",
        ]);
    }

    protected function throttleKey(): string
    {
        return Str::transliterate(
            Str::lower($this->email).'|'.request()->ip()
        );
    }
}; ?>

<div class="flex flex-col gap-6">

    <div class="text-center">

        <h1 class="text-3xl font-bold text-[#102633]">
            ¡Bienvenido de nuevo!
        </h1>

        <p class="mt-2 text-sm text-zinc-500">
            Inicia sesión para gestionar tus finanzas.
        </p>

    </div>

    <x-auth-session-status
        class="text-center"
        :status="session('status')"
    />

    <form wire:submit="login" class="flex flex-col gap-5">

        <flux:input
            wire:model="email"
            label="Correo electrónico"
            type="email"
            name="email"
            required
            autofocus
            autocomplete="email"
            placeholder="correo@ejemplo.com"
        />

        <flux:input
            wire:model="password"
            label="Contraseña"
            type="password"
            name="password"
            required
            autocomplete="current-password"
            placeholder="Ingresa tu contraseña"
            viewable
        />

        <div class="flex flex-wrap items-center justify-between gap-3">

            <flux:checkbox
                wire:model="remember"
                label="Recordarme"
            />

            @if (Route::has('password.request'))

                <a
                    href="{{ route('password.request') }}"
                    class="text-sm font-medium text-[#009B77] hover:underline"
                    wire:navigate
                >
                    ¿Olvidaste tu contraseña?
                </a>

            @endif

        </div>

        <flux:button
            variant="primary"
            type="submit"
            class="w-full !bg-[#009B77] !text-white hover:!bg-[#008566]"
        >
            Iniciar sesión
        </flux:button>

    </form>

    <div class="text-center text-sm text-zinc-600">

        ¿No tienes una cuenta?

        <a
            href="{{ route('register') }}"
            class="font-semibold text-[#009B77] hover:underline"
            wire:navigate
        >
            Regístrate
        </a>

    </div>

</div>
