<x-app-layout>

    <x-slot name="header">

        <div class="d-flex justify-content-between align-items-center">

            <h2 class="fw-bold text-dark mb-0">
                <i class="bi bi-door-open-fill me-2 text-primary"></i>
                Gestión de Habitaciones
            </h2>

            <a href="{{ route('admin.habitaciones.create') }}"
               class="btn btn-primary rounded-pill px-4 shadow-sm">

                <i class="bi bi-plus-circle me-2"></i>
                Nueva Habitación

            </a>

        </div>

    </x-slot>

    <div class="container py-4">

        {{-- ALERTA --}}
        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-4">

                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>

            </div>

        @endif


        {{-- TARJETAS --}}
        <div class="row g-4 mb-4">

            <div class="col-md-4">

                <div class="card border-0 shadow rounded-4 text-center p-4">

                    <i class="bi bi-building fs-1 text-primary mb-3"></i>

                    <h2 class="fw-bold">
                        {{ $habitaciones->count() }}
                    </h2>

                    <p class="text-muted mb-0">
                        Total Habitaciones
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="card border-0 shadow rounded-4 text-center p-4">

                    <i class="bi bi-check-circle fs-1 text-success mb-3"></i>

                    <h2 class="fw-bold">
                        {{ $habitaciones->where('estado','disponible')->count() }}
                    </h2>

                    <p class="text-muted mb-0">
                        Disponibles
                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="card border-0 shadow rounded-4 text-center p-4">

                    <i class="bi bi-x-circle fs-1 text-danger mb-3"></i>

                    <h2 class="fw-bold">
                        {{ $habitaciones->where('estado','ocupada')->count() }}
                    </h2>

                    <p class="text-muted mb-0">
                        Ocupadas
                    </p>

                </div>

            </div>

        </div>


        {{-- TABLA --}}
        <div class="card border-0 shadow rounded-4 overflow-hidden">

            <div class="card-header bg-dark text-white py-3">

                <h5 class="mb-0">
                    <i class="bi bi-table me-2"></i>
                    Lista de Habitaciones
                </h5>

            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th>ID</th>
                                <th>Número</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Estado</th>
                                <th class="text-center">
                                    Acciones
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($habitaciones as $h)

                            <tr>

                                <td>
                                    {{ $h->id }}
                                </td>

                                <td>

                                    <strong>
                                        Habitación {{ $h->num_habitacion }}
                                    </strong>

                                </td>

                                <td>

                                    <span class="badge bg-info text-dark px-3 py-2 rounded-pill">

                                        {{ $h->categoria->nombre }}

                                    </span>

                                </td>

                                <td class="fw-bold text-success">

                                    ${{ number_format($h->precio,0,',','.') }}

                                </td>

                                <td>

                                    @if($h->estado == 'disponible')

                                        <span class="badge bg-success px-3 py-2 rounded-pill">

                                            Disponible

                                        </span>

                                    @else

                                        <span class="badge bg-danger px-3 py-2 rounded-pill">

                                            Ocupada

                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <div class="d-flex justify-content-center gap-2">

                                        {{-- EDITAR --}}
                                        <a href="{{ route('admin.habitaciones.edit', $h->id) }}"
                                           class="btn btn-warning btn-sm rounded-circle">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>


                                        {{-- ELIMINAR --}}
                                        <form method="POST"
                                              action="{{ route('admin.habitaciones.destroy', $h->id) }}">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm rounded-circle"
                                                    onclick="return confirm('¿Eliminar habitación?')">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                            @empty

                            <tr>

                                <td colspan="6"
                                    class="text-center py-5 text-muted">

                                    <i class="bi bi-house-x fs-1 d-block mb-3"></i>

                                    No hay habitaciones registradas

                                </td>

                            </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>


    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</x-app-layout>