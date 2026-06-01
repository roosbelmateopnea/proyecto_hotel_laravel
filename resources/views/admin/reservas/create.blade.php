<x-app-layout>

    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-bold text-dark mb-0">
                <i class="bi bi-calendar-plus me-2 text-primary"></i>
                Nueva Reserva
            </h2>
            <a href="{{ route('admin.reservas.index') }}"
               class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i>
                Volver
            </a>
        </div>
    </x-slot>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card shadow border-0 rounded-4 overflow-hidden">

                    {{-- HEADER --}}
                    <div class="bg-dark text-white p-4">
                        <h4 class="mb-1 fw-bold">
                            <i class="bi bi-houses me-2"></i>
                            Registrar Reserva
                        </h4>
                        <small class="text-light opacity-75">
                            Completa la información para crear una reserva
                        </small>
                    </div>

                    {{-- BODY --}}
                    <div class="card-body p-5">

                        @if ($errors->any())
                            <div class="alert alert-danger rounded-4 shadow-sm">
                                <strong>Ups...</strong> Corrige estos errores:
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.reservas.store') }}" method="POST">
                            @csrf

                            <div class="row g-4">

                                {{-- CLIENTE --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Cliente</label>
                                    <select name="id_usuario"
                                            class="form-select rounded-3"
                                            required>
                                        <option value="">Seleccione cliente</option>
                                        @foreach($usuarios as $usuario)
                                            <option value="{{ $usuario->id }}">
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
                                                    data-numero="{{ $hab->num_habitacion }}">
                                                Hab. {{ $hab->num_habitacion }}
                                                - ${{ number_format($hab->precio, 0, ',', '.') }}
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
                                    <label class="form-label fw-semibold">Fecha Entrada</label>
                                    <input type="date"
                                           name="fecha_inicio"
                                           id="fecha_inicio"
                                           class="form-control rounded-3"
                                           required>
                                </div>

                                {{-- FECHA FINAL --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Fecha Salida</label>
                                    <input type="date"
                                           name="fecha_final"
                                           id="fecha_final"
                                           class="form-control rounded-3"
                                           required>
                                </div>

                                {{-- PERSONAS --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Número de Personas</label>
                                    <input type="number"
                                           name="num_personas"
                                           class="form-control rounded-3"
                                           min="1"
                                           required>
                                </div>

                                {{-- METODO PAGO --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Método de Pago</label>
                                    <select name="id_metodo_pago"
                                            class="form-select rounded-3"
                                            required>
                                        <option value="">Seleccione método</option>
                                        @foreach($metodosPago as $metodo)
                                            <option value="{{ $metodo->id }}">
                                                {{ $metodo->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- TOTAL --}}
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Precio Total</label>
                                    <input type="number"
                                           name="precio"
                                           id="precio_total"
                                           class="form-control bg-light rounded-3"
                                           placeholder="Se calcula automáticamente"
                                           readonly
                                           required>
                                </div>

                            </div>

                            {{-- BOTONES --}}
                            <div class="d-flex justify-content-end gap-3 mt-5">
                                <a href="{{ route('admin.reservas.index') }}"
                                   class="btn btn-outline-secondary rounded-pill px-4">
                                    Cancelar
                                </a>
                                <button type="submit"
                                        class="btn btn-primary rounded-pill px-5 shadow-sm">
                                    <i class="bi bi-save me-2"></i>
                                    Guardar Reserva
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


        function filtrarHabitaciones(tipo) {
            selectHabitacion.innerHTML = '';
            precioNoche.innerHTML = '$0';
            precioTotal.value = '';

            if (!tipo) {
                selectHabitacion.add(new Option('-- Seleccione tipo primero --', ''));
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

   
            selectHabitacion.add(new Option('-- Seleccione habitación --', ''));

            filtradas.forEach(o => {
                const nueva = new Option(o.text, o.value);
                nueva.setAttribute('data-precio', o.getAttribute('data-precio'));
                nueva.setAttribute('data-numero', o.getAttribute('data-numero'));
                selectHabitacion.add(nueva);
            });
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
    </script>

</x-app-layout>