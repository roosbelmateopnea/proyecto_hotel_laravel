<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-bold text-dark mb-0">
                <i class="bi bi-calendar-check me-2"></i>
                Gestión de Reservas
            </h2>

            <a href="{{ route('admin.reservas.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>
                Nueva Reserva
            </a>
        </div>
    </x-slot>

    <div class="container py-4">

        {{-- MENSAJES --}}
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

                    <i class="bi bi-calendar-check fs-1 text-primary mb-3"></i>

                    <h2 class="fw-bold">
                        {{ $reservas->count() }}
                    </h2>

                    <p class="text-muted mb-0">
                        Total Reservas
                    </p>

                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow rounded-4 text-center p-4">

                    <i class="bi bi-check-circle fs-1 text-success mb-3"></i>

                    <h2 class="fw-bold">
                        {{ $reservas->where('estado','activa')->count() }}
                    </h2>

                    <p class="text-muted mb-0">
                        Reservas Activas
                    </p>

                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow rounded-4 text-center p-4">

                    <i class="bi bi-cash-stack fs-1 text-warning mb-3"></i>

                    <h2 class="fw-bold text-success">
                        ${{ number_format($reservas->sum('precio'),0,',','.') }}
                    </h2>

                    <p class="text-muted mb-0">
                        Total Ingresos
                    </p>

                </div>
            </div>

        </div>


        {{-- TABLA --}}
        <div class="card border-0 shadow rounded-4">

            <div class="card-header bg-dark text-white rounded-top-4">
                <h5 class="mb-0">
                    <i class="bi bi-table me-2"></i>
                    Lista de Reservas
                </h5>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Habitación</th>
                                <th>Tipo</th>
                                <th>Entrada</th>
                                <th>Salida</th>
                                <th>Personas</th>
                                <th>Total</th>
                                <th>Pago</th>
                                <th>Estado</th>
                                <th class="text-center">
                                    Acciones
                                </th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($reservas as $r)

                            <tr>

                                <td>
                                    {{ $r->id }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $r->usuario->name ?? 'Sin usuario' }}
                                    </strong>
                                </td>

                                <td>
                                    Hab. {{ $r->habitacion->num_habitacion ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $r->habitacion->categoria->nombre ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $r->fecha_inicio }}
                                </td>

                                <td>
                                    {{ $r->fecha_final }}
                                </td>

                                <td>
                                    {{ $r->num_personas }}
                                </td>

                                <td class="fw-bold text-success">
                                    ${{ number_format($r->precio,0,',','.') }}
                                </td>

                                <td>
                                    {{ $r->metodoPago->nombre ?? 'N/A' }}
                                </td>

                                <td>
                                    <span class="badge bg-success">
                                        {{ ucfirst($r->estado) }}
                                    </span>
                                </td>

                                <td>

                                    <div class="d-flex gap-2 justify-content-center">

                                        {{-- EDITAR --}}
                                        <a href="{{ route('admin.reservas.edit', $r->id) }}"
                                           class="btn btn-sm btn-warning">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>


                                        {{-- PDF --}}
                                        <a href="{{ route('admin.reportes.pdf', $r->id) }}"
                                           class="btn btn-sm btn-success">

                                            <i class="bi bi-file-earmark-pdf"></i>

                                        </a>


                                        {{-- ELIMINAR --}}
                                        <form method="POST"
                                              action="{{ route('admin.reservas.destroy', $r->id) }}">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('¿Eliminar reserva?')">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                            @empty

                            <tr>
                                <td colspan="11"
                                    class="text-center py-5 text-muted">

                                    <i class="bi bi-calendar-x fs-1 d-block mb-3"></i>

                                    No hay reservas registradas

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