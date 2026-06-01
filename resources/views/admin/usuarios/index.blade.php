<x-app-layout>

    <x-slot name="header">

        <div class="d-flex justify-content-between align-items-center">

            <h2 class="fw-bold text-dark mb-0">
                <i class="bi bi-people-fill me-2"></i>
                Gestión de Usuarios
            </h2>

            <a href="{{ route('admin.usuarios.create') }}"
               class="btn btn-primary rounded-pill px-4">

                <i class="bi bi-person-plus me-2"></i>
                Nuevo Usuario

            </a>

        </div>

    </x-slot>

    <div class="container py-4">

        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm">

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

                    <i class="bi bi-people-fill fs-1 text-primary mb-3"></i>

                    <h2 class="fw-bold">
                        {{ $usuarios->count() }}
                    </h2>

                    <p class="text-muted mb-0">
                        Total Usuarios
                    </p>

                </div>

            </div>

        </div>


        {{-- TABLA --}}
        <div class="card border-0 shadow rounded-4">

            <div class="card-header bg-dark text-white rounded-top-4">

                <h5 class="mb-0">

                    <i class="bi bi-table me-2"></i>
                    Lista de Usuarios

                </h5>

            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th class="text-center">Acciones</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($usuarios as $usuario)

                            <tr>

                                <td>{{ $usuario->id }}</td>

                                <td>

                                    <strong>
                                        {{ $usuario->name }}
                                    </strong>

                                </td>

                                <td>
                                    {{ $usuario->email }}
                                </td>

                                <td>

                                    @foreach($usuario->roles as $rol)

                                        <span class="badge bg-primary">
                                            {{ $rol->name }}
                                        </span>

                                    @endforeach

                                </td>

                                <td>

                                    <div class="d-flex gap-2 justify-content-center">

                                        {{-- EDITAR --}}
                                        <a href="{{ route('admin.usuarios.edit', $usuario->id) }}"
                                           class="btn btn-warning btn-sm rounded-3">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>


                                        {{-- ELIMINAR --}}
                                        <form action="{{ route('admin.usuarios.destroy', $usuario->id) }}"
                                              method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm rounded-3"
                                                    onclick="return confirm('¿Eliminar usuario?')">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                            @empty

                            <tr>

                                <td colspan="5"
                                    class="text-center py-5 text-muted">

                                    <i class="bi bi-person-x fs-1 d-block mb-3"></i>

                                    No hay usuarios registrados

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