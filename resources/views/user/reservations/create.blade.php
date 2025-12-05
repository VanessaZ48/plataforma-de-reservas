@extends('layouts.app')

@section('title', 'Crear Reserva')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h2 class="card-title mb-0">
                        <i class="fas fa-calendar-plus text-primary me-2"></i> Crear Nueva Reserva
                    </h2>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('user.reservations.store') }}" method="POST" id="reservationForm">
                        @csrf

                        <!-- Servicio -->
                        <div class="mb-4">
                            <label for="service_id" class="form-label fw-bold">
                                <i class="fas fa-briefcase me-2"></i> Selecciona un Servicio
                            </label>
                            <select class="form-select form-select-lg" id="service_id" name="service_id" required>
                                <option value="">-- Elige un servicio --</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" 
                                            data-price="{{ $service->price }}"
                                            data-duration="{{ $service->duration_minutes }}"
                                            @if(old('service_id') == $service->id) selected @endif>
                                        {{ $service->name }} - ${{ number_format($service->price, 2) }}
                                        ({{ $service->duration_minutes }} min)
                                    </option>
                                @endforeach
                            </select>
                            @error('service_id')
                                <div class="text-danger mt-2"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <!-- Descripción del servicio (mostrada dinámicamente) -->
                        <div class="mb-4" id="serviceDescription" style="display: none;">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <span id="descriptionText"></span>
                            </div>
                        </div>

                        <!-- Fecha -->
                        <div class="mb-4">
                            <label for="reservation_date" class="form-label fw-bold">
                                <i class="fas fa-calendar-alt me-2"></i> Fecha de Reserva
                            </label>
                            <input type="date" class="form-control form-control-lg" id="reservation_date" 
                                   name="reservation_date" min="{{ now()->toDateString() }}"
                                   value="{{ old('reservation_date', now()->toDateString()) }}" required>
                            @error('reservation_date')
                                <div class="text-danger mt-2"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <!-- Hora -->
                        <div class="mb-4">
                            <label for="start_time" class="form-label fw-bold">
                                <i class="fas fa-clock me-2"></i> Hora de Reserva
                            </label>
                            <select class="form-select form-select-lg" id="start_time" name="start_time" required disabled>
                                <option value="">-- Selecciona una hora disponible --</option>
                            </select>
                            @error('start_time')
                                <div class="text-danger mt-2"><small>{{ $message }}</small></div>
                            @enderror
                            <small class="text-muted d-block mt-2">
                                <i class="fas fa-info-circle me-1"></i> 
                                Horarios disponibles: Lunes a Sábado, 09:00 - 19:00
                            </small>
                        </div>

                        <!-- Resumen -->
                        <div class="alert alert-light border">
                            <h5 class="mb-3">Resumen de Reserva</h5>
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted">Servicio:</small>
                                    <p class="mb-2" id="summaryService">-</p>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Precio:</small>
                                    <p class="mb-2 text-primary fw-bold" id="summaryPrice">$0.00</p>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Fecha:</small>
                                    <p class="mb-2" id="summaryDate">-</p>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Hora:</small>
                                    <p class="mb-0" id="summaryTime">-</p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg flex-grow-1">
                                <i class="fas fa-check me-2"></i> Confirmar Reserva
                            </button>
                            <a href="{{ route('user.dashboard') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times me-2"></i> Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const serviceSelect = document.getElementById('service_id');
    const dateInput = document.getElementById('reservation_date');
    const timeSelect = document.getElementById('start_time');
    const serviceDescription = document.getElementById('serviceDescription');
    const descriptionText = document.getElementById('descriptionText');

    // Actualizar descripción y horarios cuando cambia el servicio
    serviceSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const description = selectedOption.dataset.description || 'Sin descripción disponible';
        
        descriptionText.textContent = description;
        if (this.value) {
            serviceDescription.style.display = 'block';
        } else {
            serviceDescription.style.display = 'none';
            timeSelect.disabled = true;
        }

        updateSummary();
        loadAvailableSlots();
    });

    // Cargar horarios cuando cambia la fecha
    dateInput.addEventListener('change', loadAvailableSlots);

    // Actualizar resumen cuando cambia la hora
    timeSelect.addEventListener('change', updateSummary);

    // Cargar horarios disponibles
    function loadAvailableSlots() {
        const serviceId = serviceSelect.value;
        const date = dateInput.value;

        if (!serviceId || !date) {
            timeSelect.innerHTML = '<option value="">-- Selecciona una hora disponible --</option>';
            timeSelect.disabled = true;
            return;
        }

        timeSelect.disabled = true;
        timeSelect.innerHTML = '<option value="">Cargando...</option>';

        fetch(`{{ route('api.slots') }}?service_id=${serviceId}&date=${date}`)
            .then(response => response.json())
            .then(slots => {
                timeSelect.innerHTML = '<option value="">-- Selecciona una hora disponible --</option>';
                
                if (slots.length === 0) {
                    const option = document.createElement('option');
                    option.textContent = 'No hay horarios disponibles para esta fecha';
                    option.disabled = true;
                    timeSelect.appendChild(option);
                } else {
                    slots.forEach(slot => {
                        const option = document.createElement('option');
                        option.value = slot.time;
                        option.textContent = slot.display;
                        timeSelect.appendChild(option);
                    });
                    timeSelect.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                timeSelect.innerHTML = '<option value="">Error al cargar horarios</option>';
            });
    }

    // Actualizar resumen
    function updateSummary() {
        const serviceOption = serviceSelect.options[serviceSelect.selectedIndex];
        const serviceName = serviceOption.text.split('-')[0].trim();
        const price = serviceOption.dataset.price || '0.00';
        const date = dateInput.value ? new Date(dateInput.value).toLocaleDateString('es-ES') : '-';
        const time = timeSelect.value ? 
            `${timeSelect.options[timeSelect.selectedIndex].text}` : '-';

        document.getElementById('summaryService').textContent = serviceName;
        document.getElementById('summaryPrice').textContent = '$' + parseFloat(price).toFixed(2);
        document.getElementById('summaryDate').textContent = date;
        document.getElementById('summaryTime').textContent = time;
    }

    // Inicializar
    updateSummary();
</script>
@endpush
@endsection
