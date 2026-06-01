<link rel="stylesheet" href="{{ asset('css/app.css') }}">

<x-guest-layout>

    {{-- Botón volver --}}
    <div class="absolute top-5 left-5 z-50">
        <a href="{{ url('/') }}" class="btn-volver">
            <svg xmlns="http://www.w3.org/2000/svg" class="icono-volver" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Volver
        </a>
    </div>

    <x-authentication-card>

        <x-slot name="logo">
            <div class="text-center mb-2">
                <div class="icon-login-container">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon-login" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3-3l-3-3m3 3H9" />
                    </svg>
                </div>
                <h2 class="titulo-auth">Iniciar Sesión</h2>
                <p class="subtitulo-auth">Ingresa tus credenciales para continuar</p>
            </div>
        </x-slot>

        <x-validation-errors class="mb-4" />

        @session('status')
            <div class="mb-4 font-medium text-sm text-green-600">{{ $value }}</div>
        @endsession

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            {{-- Email --}}
            <div>
                <x-label for="email" value="Correo electrónico" />
                <x-input id="email"
                    class="block mt-1 w-full"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required autofocus
                    autocomplete="username" />
            </div>

            {{-- Password --}}
            <div>
                <x-label for="password" value="Contraseña" />
                <x-input id="password"
                    class="block mt-1 w-full"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password" />
            </div>

            {{-- Remember me --}}
            <div class="flex items-center">
                <x-checkbox id="remember_me" name="remember" />
                <span class="ms-2 text-sm text-gray-600">Recordarme</span>
            </div>

            {{-- Acciones --}}
            <div class="flex items-center justify-between mt-2">
                @if (Route::has('password.request'))
                    <a class="text-sm text-gray-500 hover:text-gray-800 underline"
                        href="{{ route('password.request') }}">
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif
                <x-button>
                    Iniciar Sesión
                </x-button>
            </div>

            {{-- Registro --}}
            <div class="text-center mt-4">
                <span class="text-sm text-gray-500">¿No tienes cuenta?</span>
                <a href="{{ route('register') }}" class="text-sm font-semibold underline ms-1" style="color:#C9A84C;">
                    Regístrate aquí
                </a>
            </div>

        </form>

    </x-authentication-card>

</x-guest-layout>


