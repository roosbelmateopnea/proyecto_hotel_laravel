<x-app-layout>

    <x-slot name="header">
        <h2 class="fw-bold text-dark">
            <i class="bi bi-pencil-square me-2"></i>
            Editar Reserva
        </h2>
    </x-slot>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow rounded-4 overflow-hidden">
                    <div class="bg-dark text-white p-4">
                        <h4 class="mb-1">
                            <i class="bi bi-calendar-check me-2"></i>
                            Actualizar Reserva
                        </h4>
                    </div>

                    <div class="card-body p-5">

                        @if ($errors->any())
                            <div class="alert alert-danger rounded-4">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('reservas.update', $reserva->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="row g-4">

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

                                        {{-- Todas las opciones con data-tipo --}}
                                        @foreach($habitaciones as $hab)
                                            <option value="{{ $hab->id }}"
                                                    data-precio="{{ $hab->precio }}"
                                                    data-numero="{{ $hab->num_habitacion }}"
                                                    {{ $hab->id == $reserva->id_habitacion ? 'selected' : '' }}>
                                                Hab. {{ $hab->num_habitacion }}
                                                - ${{ number_format($hab->precio, 0, ',', '.') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- FECHA ENTRADA --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Fecha Entrada</label>
                                    <input type="date"
                                           name="fecha_inicio"
                                           value="{{ $reserva->fecha_inicio }}"
                                           class="form-control rounded-3"
                                           required>
                                </div>

                                {{-- FECHA SALIDA --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Fecha Salida</label>
                                    <input type="date"
                                           name="fecha_final"
                                           value="{{ $reserva->fecha_final }}"
                                           class="form-control rounded-3"
                                           required>
                                </div>

                                {{-- PERSONAS --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Número de Personas</label>
                                    <input type="number"
                                           name="num_personas"
                                           value="{{ $reserva->num_personas }}"
                                           class="form-control rounded-3"
                                           min="1"
                                           required>
                                </div>

                                {{-- MÉTODO PAGO --}}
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

                                {{-- PRECIO --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Precio Total</label>
                                    <input type="number"
                                           id="precio"
                                           name="precio"
                                           value="{{ $reserva->precio }}"
                                           class="form-control rounded-3"
                                           required>
                                </div>

                            </div>

                            <div class="d-flex justify-content-end gap-3 mt-5">
                                <a href="{{ route('reservas.index') }}"
                                   class="btn btn-outline-secondary rounded-pill px-4">
                                    Cancelar
                                </a>
                                <button type="submit"
                                        class="btn btn-warning rounded-pill px-5">
                                    <i class="bi bi-save me-2"></i>
                                    Actualizar Reserva
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const selectTipo       = document.getElementById('tipo_habitacion');
        const selectHabitacion = document.getElementById('habitacion');
        const inputPrecio      = document.getElementById('precio');

        const regexPorTipo = {
            sencilla: /^10[1-3]$/,
            clasica:  /^20[1-3]$/,
            platino:  /^30[1-3]$/,
        };

  
        const todasLasOpciones = Array.from(selectHabitacion.options);

        function detectarTipoActual() {
            const opcionSeleccionada = todasLasOpciones.find(o => o.selected && o.value !== '');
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
            // Limpiar select
            selectHabitacion.innerHTML = '';

            if (!tipo) {
                const placeholder = new Option('-- Seleccione tipo primero --', '');
                selectHabitacion.add(placeholder);
                inputPrecio.value = '';
                return;
            }

            const regex = regexPorTipo[tipo];

            const filtradas = todasLasOpciones.filter(o => {
                const numero = o.getAttribute('data-numero');
                return numero && regex.test(numero);
            });

            if (filtradas.length === 0) {
                const vacia = new Option('Sin habitaciones disponibles', '');
                selectHabitacion.add(vacia);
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

            actualizarPrecio();
        }


        function actualizarPrecio() {
            const option = selectHabitacion.options[selectHabitacion.selectedIndex];
            if (!option) return;
            const valor = option.getAttribute('data-precio');
            if (valor) inputPrecio.value = valor;
        }

  
        selectTipo.addEventListener('change', () => {
            filtrarHabitaciones(selectTipo.value);
        });

        selectHabitacion.addEventListener('change', actualizarPrecio);


        detectarTipoActual();
    </script>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

</x-app-layout>