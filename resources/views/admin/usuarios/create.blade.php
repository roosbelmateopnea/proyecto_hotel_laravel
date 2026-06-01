<x-app-layout>

    <x-slot name="header">

        <div class="d-flex justify-content-between align-items-center">

            <h2 class="fw-bold text-dark mb-0">

                <i class="bi bi-person-plus-fill me-2"></i>
                Nuevo Usuario

            </h2>

            <a href="{{ route('admin.usuarios.index') }}"
               class="btn btn-outline-secondary rounded-pill px-4">

                <i class="bi bi-arrow-left me-1"></i>
                Volver

            </a>

        </div>

    </x-slot>


    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card border-0 shadow rounded-4 overflow-hidden">

                    {{-- HEADER --}}
                    <div class="bg-dark text-white p-4">

                        <h4 class="mb-1 fw-bold">

                            <i class="bi bi-person-plus me-2"></i>
                            Registrar Usuario

                        </h4>

                        <small class="opacity-75">

                            Completa la información del usuario

                        </small>

                    </div>


                    {{-- BODY --}}
                    <div class="card-body p-5">

                        @if($errors->any())

                            <div class="alert alert-danger rounded-4">

                                <ul class="mb-0">

                                    @foreach($errors->all() as $error)

                                        <li>{{ $error }}</li>

                                    @endforeach

                                </ul>

                            </div>

                        @endif


                        <form action="{{ route('admin.usuarios.store') }}"
                              method="POST">

                            @csrf

                            <div class="row g-4">

                                {{-- NOMBRE --}}
                                <div class="col-md-6">

                                    <label class="form-label fw-semibold">

                                        Nombre

                                    </label>

                                    <input type="text"
                                           name="name"
                                           class="form-control rounded-3"
                                           required>

                                </div>


                                {{-- EMAIL --}}
                                <div class="col-md-6">

                                    <label class="form-label fw-semibold">

                                        Correo Electrónico

                                    </label>

                                    <input type="email"
                                           name="email"
                                           class="form-control rounded-3"
                                           required>

                                </div>


                                {{-- PASSWORD --}}
                                <div class="col-md-6">

                                    <label class="form-label fw-semibold">

                                        Contraseña

                                    </label>

                                    <input type="password"
                                           name="password"
                                           class="form-control rounded-3"
                                           required>

                                </div>


                                {{-- ROL --}}
                                <div class="col-md-6">

                                    <label class="form-label fw-semibold">

                                        Rol

                                    </label>

                                    <select name="role"
                                            class="form-select rounded-3"
                                            required>

                                        <option value="">
                                            Seleccione rol
                                        </option>

                                        @foreach($roles as $rol)

                                            <option value="{{ $rol->name }}">

                                                {{ $rol->name }}

                                            </option>

                                        @endforeach

                                    </select>

                                </div>

                            </div>


                            {{-- BOTONES --}}
                            <div class="d-flex justify-content-end gap-3 mt-5">

                                <a href="{{ route('admin.usuarios.index') }}"
                                   class="btn btn-outline-secondary rounded-pill px-4">

                                    Cancelar

                                </a>

                                <button type="submit"
                                        class="btn btn-primary rounded-pill px-5">

                                    <i class="bi bi-save me-2"></i>
                                    Guardar Usuario

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</x-app-layout>