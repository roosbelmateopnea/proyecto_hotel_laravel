<link rel="stylesheet" href="{{ asset('css/app.css') }}">

<x-guest-layout>

    {{-- Botón volver arriba izquierda --}}
    <div class="absolute top-5 left-5 z-50">
        <a href="{{ url('/') }}" class="btn-volver">

            <svg xmlns="http://www.w3.org/2000/svg"
                class="icono-volver"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 19l-7-7 7-7" />
            </svg>

            Volver
        </a>
    </div>

    <x-authentication-card>

        {{-- Logo/Login Moderno --}}
        <x-slot name="logo">
            <div class="text-center">

                {{-- Icono login --}}
                <div class="icon-login-container">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="icon-login"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3-3l-3-3m3 3H9" />
                    </svg>
                </div>

                <h2 class="titulo-auth">
                    Iniciar Sesión
                </h2>

                <p class="subtitulo-auth">
                    Ingresa tus credenciales
                </p>
            </div>
        </x-slot>

        <x-validation-errors class="mb-4" />

        @session('status')
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ $value }}
            </div>
        @endsession

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div>
                <x-label for="email" value="Correo electrónico" />
                <x-input id="email"
                    class="block mt-1 w-full"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autofocus
                    autocomplete="username" />
            </div>

            {{-- Password --}}
            <div class="mt-4">
                <x-label for="password" value="Contraseña" />
                <x-input id="password"
                    class="block mt-1 w-full"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password" />
            </div>

            {{-- Remember me --}}
            <div class="block mt-4">
                <label for="remember_me" class="flex items-center">
                    <x-checkbox id="remember_me" name="remember" />
                    <span class="ms-2 text-sm text-gray-600">
                        Recordarme
                    </span>
                </label>
            </div>

            {{-- Botones --}}
            <div class="flex items-center justify-end mt-4">

                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 hover:text-gray-900"
                        href="{{ route('password.request') }}">
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif

                <x-button class="ms-4">
                    Iniciar Sesión
                </x-button>
            </div>

        </form>

    </x-authentication-card>

</x-guest-layout>