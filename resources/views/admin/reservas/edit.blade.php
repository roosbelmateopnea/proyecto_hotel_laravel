<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <i class="bi bi-pencil-square me-2"></i>
            Editar Reserva
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="card border-0 shadow rounded-4">

                <div class="card-header bg-dark text-white rounded-top-4">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar-check me-2"></i>
                        Actualizar Reserva
                    </h5>
                </div>

                <div class="card-body p-4">

                    @if($errors->any())
                        <div class="alert alert-danger rounded-4">
                            <ul class="mb-0">
                                @foreach($errors->all() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ route('admin.reservas.update', $reserva->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">

                            {{-- CLIENTE --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Cliente</label>
                                <select name="id_usuario"
                                        class="form-select rounded-3"
                                        required>
                                    @foreach($usuarios as $usuario)
                                        <option value="{{ $usuario->id }}"
                                            {{ $usuario->id == $reserva->id_usuario ? 'selected' : '' }}>
                                            {{ $usuario->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- TIPO DE HABITACIÓN --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tipo de Habitación</label>
                                <select id="tipo_habitacion" class="form-select rounded-3">
                                    <option value="">-- Seleccione un tipo --</option>
                                    <option value="sencilla"> Sencilla</option>
                                    <option value="clasica"> Clásica</option>
                                    <option value="platino"> Platino</option>
                                </select>
                            </div>

                            {{-- HABITACIÓN (filtrada) --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Habitación</label>
                                <select name="id_habitacion"
                                        id="habitacion"
                                        class="form-select rounded-3"
                                        required>
                                    <option value="">-- Seleccione tipo primero --</option>

                                    @foreach($habitaciones as $hab)
                                        <option value="{{ $hab->id }}"
                                                data-precio="{{ $hab->precio }}"
                                                data-numero="{{ $hab->num_habitacion }}"
                                                {{ $hab->id == $reserva->id_habitacion ? 'selected' : '' }}>
                                            Habitación {{ $hab->num_habitacion }}
                                            — ${{ number_format($hab->precio, 0, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- PRECIO NOCHE --}}
                            <div class="col-12">
                                <div class="alert alert-secondary rounded-4 text-center">
                                    <small class="text-muted d-block">Precio por Noche</small>
                                    <strong id="precioNoche" class="fs-4 text-success">$0</strong>
                                </div>
                            </div>

                            {{-- FECHA INICIO --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Fecha Llegada</label>
                                <input type="date"
                                       name="fecha_inicio"
                                       id="fecha_inicio"
                                       class="form-control rounded-3"
                                       value="{{ $reserva->fecha_inicio }}"
                                       required>
                            </div>

                            {{-- FECHA FINAL --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Fecha Salida</label>
                                <input type="date"
                                       name="fecha_final"
                                       id="fecha_final"
                                       class="form-control rounded-3"
                                       value="{{ $reserva->fecha_final }}"
                                       required>
                            </div>

                            {{-- PERSONAS --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Número de Personas</label>
                                <input type="number"
                                       name="num_personas"
                                       class="form-control rounded-3"
                                       min="1"
                                       value="{{ $reserva->num_personas }}"
                                       required>
                            </div>

                            {{-- METODO PAGO --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Método de Pago</label>
                                <select name="id_metodo_pago"
                                        class="form-select rounded-3"
                                        required>
                                    @foreach($metodosPago as $metodo)
                                        <option value="{{ $metodo->id }}"
                                            {{ $metodo->id == $reserva->id_metodo_pago ? 'selected' : '' }}>
                                            {{ $metodo->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- TOTAL --}}
                            <div class="col-12">
                                <label class="form-label fw-semibold">Total Reserva</label>
                                <input type="number"
                                       name="precio"
                                       id="precio_total"
                                       class="form-control bg-light rounded-3"
                                       value="{{ $reserva->precio }}"
                                       readonly
                                       required>
                            </div>

                        </div>

                        {{-- BOTONES --}}
                        <div class="d-flex gap-2 mt-4">
                            <button type="submit"
                                    class="btn btn-primary px-5 rounded-3">
                                <i class="bi bi-save me-2"></i>
                                Actualizar
                            </button>
                            <a href="{{ route('admin.reservas.index') }}"
                               class="btn btn-outline-secondary rounded-3">
                                Cancelar
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const selectTipo       = document.getElementById('tipo_habitacion');
        const selectHabitacion = document.getElementById('habitacion');
        const fechaInicio      = document.getElementById('fecha_inicio');
        const fechaFinal       = document.getElementById('fecha_final');
        const precioTotal      = document.getElementById('precio_total');
        const precioNoche      = document.getElementById('precioNoche');

        const regexPorTipo = {
            sencilla: /^10[1-3]$/,
            clasica:  /^20[1-3]$/,
            platino:  /^30[1-3]$/,
        };

        const todasLasOpciones = Array.from(selectHabitacion.options)
            .filter(o => o.value !== '');

   
        function detectarTipoActual() {
            const opcionSeleccionada = todasLasOpciones.find(o => o.selected);
            if (!opcionSeleccionada) return;

            const numero = opcionSeleccionada.getAttribute('data-numero');

            for (const [tipo, regex] of Object.entries(regexPorTipo)) {
                if (regex.test(numero)) {
                    selectTipo.value = tipo;
                    filtrarHabitaciones(tipo, opcionSeleccionada.value);
                    break;
                }
            }
        }

    
        function filtrarHabitaciones(tipo, mantenerValor = null) {
            selectHabitacion.innerHTML = '';

            if (!tipo) {
                selectHabitacion.add(new Option('-- Seleccione tipo primero --', ''));
                precioNoche.innerHTML = '$0';
                precioTotal.value = '';
                return;
            }

            const regex = regexPorTipo[tipo];

            const filtradas = todasLasOpciones.filter(o =>
                regex.test(o.getAttribute('data-numero'))
            );

            if (filtradas.length === 0) {
                selectHabitacion.add(new Option('Sin habitaciones disponibles', ''));
                return;
            }

            filtradas.forEach(o => {
                const nueva = new Option(o.text, o.value);
                nueva.setAttribute('data-precio', o.getAttribute('data-precio'));
                nueva.setAttribute('data-numero', o.getAttribute('data-numero'));
                if (mantenerValor && o.value === mantenerValor) {
                    nueva.selected = true;
                }
                selectHabitacion.add(nueva);
            });

            calcularTotal();
        }

        function calcularTotal() {
            const option = selectHabitacion.options[selectHabitacion.selectedIndex];
            if (!option) return;

            const precio = parseFloat(option.dataset.precio || 0);
            precioNoche.innerHTML = '$' + precio.toLocaleString('es-CO');

            const inicio = new Date(fechaInicio.value);
            const final  = new Date(fechaFinal.value);

            if (fechaInicio.value && fechaFinal.value && final > inicio) {
                const noches = Math.ceil((final - inicio) / (1000 * 60 * 60 * 24));
                precioTotal.value = noches * precio;
            }
        }

        selectTipo.addEventListener('change', () => {
            filtrarHabitaciones(selectTipo.value);
        });

        selectHabitacion.addEventListener('change', calcularTotal);
        fechaInicio.addEventListener('change', calcularTotal);
        fechaFinal.addEventListener('change', calcularTotal);

        detectarTipoActual();
    </script>

</x-app-layout>