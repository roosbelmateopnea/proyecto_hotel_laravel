<x-app-layout>

    <x-slot name="header">

        <div class="d-flex justify-content-between align-items-center">

            <h2 class="fw-bold text-dark mb-0">
                <i class="bi bi-pencil-square me-2 text-warning"></i>
                Editar Habitación
            </h2>

            <a href="{{ route('admin.habitaciones.index') }}"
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

                        <h4 class="fw-bold mb-1">

                            <i class="bi bi-door-open-fill me-2"></i>
                            Actualizar Habitación

                        </h4>

                        <small class="opacity-75">
                            Modifica la información de la habitación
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


                        <form action="{{ route('admin.habitaciones.update', $habitacion->id) }}"
                              method="POST">

                            @csrf
                            @method('PUT')

                            <div class="row g-4">

                                {{-- NÚMERO --}}
                                <div class="col-md-6">

                                    <label class="form-label fw-semibold">
                                        Número Habitación
                                    </label>

                                    <input type="text"
                                           name="num_habitacion"
                                           class="form-control rounded-3"
                                           value="{{ $habitacion->num_habitacion }}"
                                           required>

                                </div>


                                {{-- CATEGORÍA --}}
                                <div class="col-md-6">

                                    <label class="form-label fw-semibold">
                                        Categoría
                                    </label>

                                    <select name="id_categoria"
                                            class="form-select rounded-3">

                                        @foreach($categorias as $categoria)

                                            <option value="{{ $categoria->id }}"
                                                {{ $habitacion->id_categoria == $categoria->id ? 'selected' : '' }}>

                                                {{ $categoria->nombre }}

                                            </option>

                                        @endforeach

                                    </select>

                                </div>


                                {{-- PRECIO --}}
                                <div class="col-md-6">

                                    <label class="form-label fw-semibold">
                                        Precio
                                    </label>

                                    <input type="number"
                                           name="precio"
                                           class="form-control rounded-3"
                                           value="{{ $habitacion->precio }}"
                                           required>

                                </div>


                                {{-- ESTADO --}}
                                <div class="col-md-6">

                                    <label class="form-label fw-semibold">
                                        Estado
                                    </label>

                                    <select name="estado"
                                            class="form-select rounded-3">

                                        <option value="disponible"
                                            {{ $habitacion->estado == 'disponible' ? 'selected' : '' }}>

                                            Disponible

                                        </option>

                                        <option value="ocupada"
                                            {{ $habitacion->estado == 'ocupada' ? 'selected' : '' }}>

                                            Ocupada

                                        </option>

                                    </select>

                                </div>

                            </div>


                            {{-- BOTONES --}}
                            <div class="d-flex justify-content-end gap-3 mt-5">

                                <a href="{{ route('admin.habitaciones.index') }}"
                                   class="btn btn-outline-secondary rounded-pill px-4">

                                    Cancelar

                                </a>

                                <button type="submit"
                                        class="btn btn-warning rounded-pill px-5 shadow-sm">

                                    <i class="bi bi-save me-2"></i>
                                    Actualizar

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