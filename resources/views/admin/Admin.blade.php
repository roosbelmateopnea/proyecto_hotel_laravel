{{-- resources/views/admin/home.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard — Hotel Luxury
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Alertas de sesión --}}
            @if(session('success'))
                <div class="alert alert-{{ session('alert_type', 'success') }} alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Tarjetas de estadísticas (solo admin) --}}
            @can('admin.habitaciones.index')
            <div class="row g-4 mb-5">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center p-4" style="border-left: 4px solid #C9A84C !important;">
                        <i class="bi bi-calendar-check fs-1 mb-2" style="color:#C9A84C;"></i>
                        <h3 class="fw-bold">{{ $totalReservas }}</h3>
                        <p class="text-muted mb-0">Reservas Activas</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center p-4" style="border-left: 4px solid #0d6efd !important;">
                        <i class="bi bi-door-open fs-1 mb-2 text-primary"></i>
                        <h3 class="fw-bold">{{ $totalHabitaciones }}</h3>
                        <p class="text-muted mb-0">Habitaciones</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center p-4" style="border-left: 4px solid #198754 !important;">
                        <i class="bi bi-people fs-1 mb-2 text-success"></i>
                        <h3 class="fw-bold">{{ $totalUsuarios }}</h3>
                        <p class="text-muted mb-0">Clientes</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center p-4" style="border-left: 4px solid #dc3545 !important;">
                        <i class="bi bi-cash-stack fs-1 mb-2 text-danger"></i>
                        <h3 class="fw-bold">${{ number_format($ingresosMes, 0, ',', '.') }}</h3>
                        <p class="text-muted mb-0">Ingresos este mes</p>
                    </div>
                </div>
            </div>
            @endcan

            {{-- Accesos rápidos --}}
            <div class="row g-3 mb-5">
                @can('admin.reservas.create')
                <div class="col-md-3">
                    <a href="{{ route('admin.reservas.create') }}" class="btn w-100 py-3 btn-outline-primary">
                        <i class="bi bi-plus-circle me-2"></i>Nueva Reserva
                    </a>
                </div>
                @endcan
                @can('admin.habitaciones.create')
                <div class="col-md-3">
                    <a href="{{ route('admin.habitaciones.create') }}" class="btn w-100 py-3 btn-outline-warning">
                        <i class="bi bi-door-open me-2"></i>Nueva Habitación
                    </a>
                </div>
                @endcan
                @can('admin.reservas.index')
                <div class="col-md-3">
                    <a href="{{ route('admin.reservas.index') }}" class="btn w-100 py-3 btn-outline-success">
                        <i class="bi bi-list-check me-2"></i>Ver Reservas
                    </a>
                </div>
                @endcan
                @can('admin.reportes.index')
                <div class="col-md-3">
                    <a href="{{ route('admin.reportes.index') }}" class="btn w-100 py-3 btn-outline-danger">
                        <i class="bi bi-bar-chart me-2"></i>Reportes
                    </a>
                </div>
                @endcan
            </div>

            {{-- Reservas recientes --}}
            @can('admin.habitaciones.index')
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Reservas Recientes</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Cliente</th>
                                    <th>Habitación</th>
                                    <th>Fecha Inicio</th>
                                    <th>Fecha Final</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reservasRecientes as $r)
                                <tr>
                                    <td>{{ $r->usuario->name }} {{ $r->usuario->last_name }}</td>
                                    <td>Hab. #{{ $r->habitacion->num_habitacion }} ({{ $r->habitacion->categoria->nombre }})</td>
                                    <td>{{ $r->fecha_inicio }}</td>
                                    <td>{{ $r->fecha_final }}</td>
                                    <td class="fw-bold text-success">${{ number_format($r->precio, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge bg-success">{{ ucfirst($r->estado) }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No hay reservas recientes.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endcan

        </div>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>