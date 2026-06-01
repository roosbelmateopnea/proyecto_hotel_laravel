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

        {{-- Logo Registro Moderno --}}
        <x-slot name="logo">
            <div class="text-center">

                {{-- Icono Registro --}}
                <div class="icon-register-container">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="icon-register"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M18 9v6m3-3h-6M15 21H9a6 6 0 01-6-6V9a6 6 0 016-6h6a6 6 0 016 6v6" />
                    </svg>
                </div>

                <h2 class="titulo-auth">
                    Crear Cuenta
                </h2>

                <p class="subtitulo-auth">
                    Regístrate para continuar
                </p>
            </div>
        </x-slot>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="grid grid-cols-2 gap-4">

                <div>
                    <x-label for="name" value="Nombre" />
                    <x-input id="name"
                        class="block mt-1 w-full"
                        type="text"
                        name="name"
                        :value="old('name')"
                        required autofocus />
                </div>

                <div>
                    <x-label for="last_name" value="Apellido" />
                    <x-input id="last_name"
                        class="block mt-1 w-full"
                        type="text"
                        name="last_name"
                        :value="old('last_name')"
                        required />
                </div>

                <div>
                    <x-label for="document_type_id"
                        value="Tipo de Documento" />

                    <select id="document_type_id"
                        name="document_type_id"
                        class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">

                        <option value="">
                            Seleccione...
                        </option>

                        @foreach($documentos as $doc)
                            <option value="{{ $doc->id }}"
                                {{ old('document_type_id') == $doc->id ? 'selected' : '' }}>
                                {{ $doc->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-label for="document_number"
                        value="Número de Documento" />

                    <x-input id="document_number"
                        class="block mt-1 w-full"
                        type="text"
                        name="document_number"
                        :value="old('document_number')"
                        required />
                </div>

                <div>
                    <x-label for="phone"
                        value="Teléfono" />

                    <x-input id="phone"
                        class="block mt-1 w-full"
                        type="tel"
                        name="phone"
                        :value="old('phone')"
                        required />
                </div>

                <div>
                    <x-label for="email"
                        value="Correo Electrónico" />

                    <x-input id="email"
                        class="block mt-1 w-full"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required />
                </div>

                <div>
                    <x-label for="password"
                        value="Contraseña" />

                    <x-input id="password"
                        class="block mt-1 w-full"
                        type="password"
                        name="password"
                        required />
                </div>

                <div>
                    <x-label for="password_confirmation"
                        value="Confirmar Contraseña" />

                    <x-input id="password_confirmation"
                        class="block mt-1 w-full"
                        type="password"
                        name="password_confirmation"
                        required />
                </div>

            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="mt-4">
                    <x-label for="terms">
                        <div class="flex items-center">
                            <x-checkbox name="terms"
                                id="terms"
                                required />

                            <div class="ms-2 text-sm text-gray-600">
                                Acepto los términos y condiciones
                            </div>
                        </div>
                    </x-label>
                </div>
            @endif

            <div class="flex items-center justify-end mt-5">

                <a class="underline text-sm text-gray-600 hover:text-gray-900"
                    href="{{ route('login') }}">

                    ¿Ya tienes cuenta?
                </a>

                <x-button class="ms-4">
                    Registrar
                </x-button>

            </div>

        </form>

    </x-authentication-card>

</x-guest-layout>