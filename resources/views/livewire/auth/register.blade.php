
<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {

    public string $name = '';
    public string $apellido = '';
    public string $email = '';
    public string $telefono = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register(): void
    {
        $this->name = trim($this->name);
        $this->apellido = trim($this->apellido);
        $this->email = strtolower(trim($this->email));

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:100'],

            'apellido' => ['required', 'string', 'max:100'],

            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                'unique:users,email',
                'unique:usuario,correo',
            ],

            'telefono' => [
                'required',
                'regex:/^[0-9]{10}$/',
            ],

            'password' => [
                'required',
                'string',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        $user = DB::transaction(function () use ($validated) {

            // Crear usuario en TaskCash
            $idUsuario = DB::table('usuario')->insertGetId([
                'nombre' => $validated['name'],
                'apellido' => $validated['apellido'],
                'correo' => $validated['email'],
                'telefono' => $validated['telefono'],
                'password_hash' => Hash::make(
                    bin2hex(random_bytes(32))
                ),
                'rol' => 'usuario',
                'estado' => 1,
                'fecha_registro' => now(),
            ]);

            // Crear cuenta de autenticación en Laravel
            return User::create([
                'name' => $validated['name'] . ' ' .
                          $validated['apellido'],

                'email' => $validated['email'],

                'password' => Hash::make(
                    $validated['password']
                ),

                'id_usuario' => $idUsuario,
            ]);
        });

        event(new Registered($user));

        Auth::login($user);

        request()->session()->regenerate();

        $this->redirect(
            route('dashboard', absolute: false),
            navigate: true
        );
    }
}; ?>

<div class="flex flex-col gap-6">

    <x-auth-header
        title="Crea tu cuenta en TaskCash"
        description="Comienza a organizar tus finanzas personales"
    />

    <x-auth-session-status
        class="text-center"
        :status="session('status')"
    />

    <form wire:submit="register" class="flex flex-col gap-5">

        <!-- Nombre -->
        <flux:input
            wire:model="name"
            id="name"
            label="Nombre"
            type="text"
            name="name"
            required
            autofocus
            maxlength="100"
            autocomplete="given-name"
            placeholder="Ingresa tu nombre"
        />

        <!-- Apellido -->
        <flux:input
            wire:model="apellido"
            id="apellido"
            label="Apellido"
            type="text"
            name="apellido"
            required
            maxlength="100"
            autocomplete="family-name"
            placeholder="Ingresa tu apellido"
        />

        <!-- Correo electrónico -->
        <flux:input
            wire:model="email"
            id="email"
            label="Correo electrónico"
            type="email"
            name="email"
            required
            maxlength="150"
            autocomplete="email"
            placeholder="correo@ejemplo.com"
        />

        <!-- Teléfono -->
        <flux:input
            wire:model="telefono"
            id="telefono"
            label="Teléfono"
            type="tel"
            name="telefono"
            required
            maxlength="10"
            autocomplete="tel"
            placeholder="3001234567"
        />

        <!-- Contraseña -->
        <flux:input
            wire:model="password"
            id="password"
            label="Contraseña"
            type="password"
            name="password"
            required
            autocomplete="new-password"
            placeholder="Ingresa tu contraseña"
        />

        <!-- Confirmar contraseña -->
        <flux:input
            wire:model="password_confirmation"
            id="password_confirmation"
            label="Confirmar contraseña"
            type="password"
            name="password_confirmation"
            required
            autocomplete="new-password"
            placeholder="Repite tu contraseña"
        />

        <div class="flex items-center justify-end">

            <flux:button
                type="submit"
                variant="primary"
                class="w-full"
            >
                Crear cuenta
            </flux:button>

        </div>

    </form>

    <div class="space-x-1 text-center text-sm text-zinc-600 dark:text-zinc-400">

        ¿Ya tienes una cuenta?

        <x-text-link href="{{ route('login') }}">
            Iniciar sesión
        </x-text-link>

    </div>

</div>
