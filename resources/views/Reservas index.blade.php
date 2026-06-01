{{-- resources/views/admin/reservas/index.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-0">
                <i class="bi bi-calendar-check me-2"></i>Gestión de Reservas
            </h2>
            @can('admin.reservas.create')
            <a href="{{ route('admin.reservas.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Nueva Reserva
            </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="alert alert-{{ session('alert_type', 'success') }} alert-dismissible fade show mb-4">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    @can('admin.habitaciones.index')
                                    <th>Cliente</th>
                                    @endcan
                                    <th>Habitación</th>
                                    <th>Fecha Inicio</th>
                                    <th>Fecha Final</th>
                                    <th>Personas</th>
                                    <th>Total</th>
                                    <th>Método Pago</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reservas as $r)
                                <tr>
                                    <td>{{ $r->id }}</td>
                                    @can('admin.habitaciones.index')
                                    <td>{{ $r->usuario->name }} {{ $r->usuario->last_name }}</td>
                                    @endcan
                                    <td>
                                        <strong>Hab. #{{ $r->habitacion->num_habitacion }}</strong><br>
                                        <small class="text-muted">{{ $r->habitacion->categoria->nombre }}</small>
                                    </td>
                                    <td>{{ $r->fecha_inicio }}</td>
                                    <td>{{ $r->fecha_final }}</td>
                                    <td>{{ $r->num_personas }}</td>
                                    <td class="fw-bold text-success">${{ number_format($r->precio, 0, ',', '.') }}</td>
                                    <td>{{ $r->metodoPago->nombre }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            @can('admin.reservas.edit')
                                            <a href="{{ route('admin.reservas.edit', $r) }}"
                                               class="btn btn-sm btn-outline-info" title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            @endcan

                                            @can('admin.reportes.index')
                                            <a href="{{ route('admin.reportes.pdf', $r) }}"
                                               class="btn btn-sm btn-outline-success" target="_blank" title="PDF">
                                                <i class="bi bi-file-earmark-pdf"></i>
                                            </a>
                                            @endcan

                                            @can('admin.reservas.destroy')
                                            <form method="POST" action="{{ route('admin.reservas.destroy', $r) }}"
                                                  onsubmit="return confirm('¿Cancelar esta reserva?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Cancelar">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5 text-muted">
                                        <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                                        No hay reservas activas.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @can('admin.reportes.index')
            <div class="mt-3">
                <a href="{{ route('admin.reportes.excel') }}"
                   class="btn btn-success">
                    <i class="bi bi-file-earmark-excel me-2"></i>Exportar Excel
                </a>
            </div>
            @endcan

        </div>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>