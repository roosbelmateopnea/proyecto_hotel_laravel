<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard — Hotel Luxury
        </h2>
    </x-slot>

    <div class="container py-5">

        <div class="row g-4 mb-5">

            <div class="col-md-3">
                <div class="card shadow border-0 rounded-4 text-center p-4">

                    <h1 class="fw-bold text-primary">
                        {{ $totalReservas ?? 0 }}
                    </h1>

                    <h5>Reservas Activas</h5>

                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow border-0 rounded-4 text-center p-4">

                    <h1 class="fw-bold text-warning">
                        {{ $totalHabitaciones ?? 0 }}
                    </h1>

                    <h5>Habitaciones</h5>

                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow border-0 rounded-4 text-center p-4">

                    <h1 class="fw-bold text-success">
                        {{ $totalUsuarios ?? 0 }}
                    </h1>

                    <h5>Clientes</h5>

                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow border-0 rounded-4 text-center p-4">

                    <h1 class="fw-bold text-danger">
                        ${{ number_format($ingresosMes ?? 0,0,',','.') }}
                    </h1>

                    <h5>Ingresos del mes</h5>

                </div>
            </div>

        </div>

        <div class="row g-4 mb-5">

            <div class="col-md-3">
                <a href="{{ route('admin.reservas.index') }}"
                   class="text-decoration-none">

                    <div class="card shadow border-0 rounded-4 text-center p-4 hover-card">

                        <h5 class="fw-bold">
                            Reservas
                        </h5>

                        <p class="text-muted">
                            Gestionar reservas
                        </p>

                    </div>

                </a>
            </div>

            <div class="col-md-3">
                <a href="{{ route('admin.habitaciones.index') }}"
                   class="text-decoration-none">

                    <div class="card shadow border-0 rounded-4 text-center p-4 hover-card">

                        <h5 class="fw-bold">
                            Habitaciones
                        </h5>

                        <p class="text-muted">
                            Administrar habitaciones
                        </p>

                    </div>

                </a>
            </div>

            <div class="col-md-3">
                <a href="{{ route('admin.usuarios.index') }}"
                   class="text-decoration-none">

                    <div class="card shadow border-0 rounded-4 text-center p-4 hover-card">

                        <h5 class="fw-bold">
                            Usuarios
                        </h5>

                        <p class="text-muted">
                            Gestionar clientes
                        </p>

                    </div>

                </a>
            </div>

            <div class="col-md-3">
                <a href="{{ route('admin.reportes.index') }}"
                   class="text-decoration-none">

                    <div class="card shadow border-0 rounded-4 text-center p-4 hover-card">

                        <h5 class="fw-bold">
                            Reportes
                        </h5>

                        <p class="text-muted">
                            Ver estadísticas
                        </p>

                    </div>

                </a>
            </div>

        </div>

        <div class="card shadow border-0 rounded-4">

            <div class="card-header bg-dark text-white">
                Reservas Recientes
            </div>

            <div class="card-body">

                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>Habitación</th>
                            <th>Entrada</th>
                            <th>Salida</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($reservasRecientes as $r)

                        <tr>
                            <td>
                                {{ $r->habitacion->num_habitacion ?? 'Sin habitación' }}
                            </td>

                            <td>
                                {{ $r->fecha_inicio }}
                            </td>

                            <td>
                                {{ $r->fecha_final }}
                            </td>

                            <td>
                                ${{ number_format($r->precio,0,',','.') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center">
                                No hay reservas
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <style>
        .hover-card{
            transition: .3s;
        }

        .hover-card:hover{
            transform: translateY(-5px);
        }
    </style>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
</x-app-layout>