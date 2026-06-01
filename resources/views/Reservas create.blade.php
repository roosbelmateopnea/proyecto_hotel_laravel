{{-- resources/views/admin/reservas/create.blade.php --}}
{{-- (La vista de edit es igual pero con $reserva y método PUT) --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <i class="bi bi-plus-circle me-2"></i>Nueva Reserva
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Datos de la Reserva</h5>
                </div>
                <div class="card-body p-4">

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.reservas.store') }}">
                        @csrf

                        <div class="row g-3">
                            {{-- Tipo de habitación --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tipo de Habitación</label>
                                <select id="tipo_habitacion" class="form-select">
                                    <option value="">Seleccione...</option>
                                    @foreach($categorias as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Habitación --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Habitación</label>
                                <select name="id_habitacion" id="habitacionSelect" class="form-select" required>
                                    <option value="">Seleccione tipo primero</option>
                                </select>
                            </div>

                            {{-- Precio por noche --}}
                            <div class="col-12">
                                <div class="alert alert-secondary text-center py-2">
                                    <small class="text-muted d-block">Precio / Noche</small>
                                    <strong id="labelPrecio" class="fs-5">$0</strong>
                                    <input type="hidden" name="precio" id="inputPrecio" value="0">
                                </div>
                            </div>

                            {{-- Fechas --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Fecha de Llegada</label>
                                <input type="date" name="fecha_inicio" id="f_inicio"
                                       class="form-control" min="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Fecha de Salida</label>
                                <input type="date" name="fecha_final" id="f_final"
                                       class="form-control" min="{{ date('Y-m-d') }}" required>
                            </div>

                            {{-- Personas --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">N° de Huéspedes</label>
                                <input type="number" name="num_personas" class="form-control"
                                       min="1" value="1" required>
                            </div>

                            {{-- Método de pago --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Método de Pago</label>
                                <select name="id_metodo_pago" class="form-select" required>
                                    @foreach($metodosPago as $m)
                                        <option value="{{ $m->id }}">{{ $m->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Total --}}
                            <div class="col-12">
                                <div class="alert alert-primary text-center py-2">
                                    <strong>Total Estancia: <span id="totalReserva">$0</span></strong>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="bi bi-save me-2"></i>Guardar Reserva
                            </button>
                            <a href="{{ route('admin.reservas.index') }}" class="btn btn-outline-secondary">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    const habitacionSelect = document.getElementById('habitacionSelect');
    const precioInput      = document.getElementById('inputPrecio');
    const labelPrecio      = document.getElementById('labelPrecio');
    const totalReserva     = document.getElementById('totalReserva');
    const fInicio          = document.getElementById('f_inicio');
    const fFinal           = document.getElementById('f_final');

    document.getElementById('tipo_habitacion').addEventListener('change', async (e) => {
        const idCat = e.target.value;
        if (!idCat) {
            habitacionSelect.innerHTML = '<option value="">Seleccione tipo primero</option>';
            return;
        }
        const res  = await fetch(`/admin/reservas/rooms-by-type?type_room_id=${idCat}`);
        const json = await res.json();
        habitacionSelect.innerHTML = '<option value="">Seleccione habitación</option>';
        json.data.forEach(h => {
            habitacionSelect.innerHTML += `<option value="${h.id}" data-precio="${h.precio}">Habitación ${h.num_habitacion} — $${parseInt(h.precio).toLocaleString('es-CO')}/noche</option>`;
        });
    });

    habitacionSelect.addEventListener('change', (e) => {
        const option = e.target.options[e.target.selectedIndex];
        const precio = option.dataset.precio || 0;
        habitacionSelect.dataset.precioNoche = precio;
        labelPrecio.innerText = '$' + parseInt(precio).toLocaleString('es-CO');
        calcularTotal();
    });

    fInicio.addEventListener('change', function () {
        const sig = new Date(this.value);
        sig.setDate(sig.getDate() + 1);
        fFinal.min = sig.toISOString().split('T')[0];
        if (fFinal.value && fFinal.value <= this.value) fFinal.value = '';
        calcularTotal();
    });

    fFinal.addEventListener('change', calcularTotal);

    function calcularTotal() {
        const p  = parseFloat(habitacionSelect.dataset.precioNoche) || 0;
        const d1 = new Date(fInicio.value);
        const d2 = new Date(fFinal.value);
        if (p > 0 && fInicio.value && fFinal.value && d2 > d1) {
            const noches = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24));
            const total  = noches * p;
            totalReserva.innerText = '$' + total.toLocaleString('es-CO');
            precioInput.value = total;
        } else {
            totalReserva.innerText = '$0';
            precioInput.value = 0;
        }
    }
    </script>
</x-app-layout>