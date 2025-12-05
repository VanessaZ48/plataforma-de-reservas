@extends('layouts.app')

@section('title', 'Mis Reservas')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1><i class="fas fa-list text-primary me-2"></i> Mis Reservas</h1>
                <a href="{{ route('user.reservations.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i> Nueva Reserva
                </a>
            </div>
        </div>
    </div>

    <!-- Filtro por estado -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="btn-group" role="group">
                <a href="{{ route('user.reservations.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-list me-2"></i> Todas
                </a>
                <a href="#" onclick="filterReservations('pending')" class="btn btn-outline-warning">
                    <i class="fas fa-clock me-2"></i> Pendientes
                </a>
                <a href="#" onclick="filterReservations('confirmed')" class="btn btn-outline-info">
                    <i class="fas fa-check me-2"></i> Confirmadas
                </a>
                <a href="#" onclick="filterReservations('completed')" class="btn btn-outline-success">
                    <i class="fas fa-check-circle me-2"></i> Completadas
                </a>
            </div>
        </div>
    </div>

    <!-- Lista de reservas -->
    <div class="row">
        <div class="col-lg-12">
            @if($reservations->count() > 0)
                <div class="row">
                    @foreach($reservations as $reservation)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card border-0 shadow-sm h-100 reservation-card" 
                                 data-status="{{ $reservation->status }}">
                                <div class="card-body">
                                    <!-- Estado -->
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title mb-0">{{ $reservation->service->name }}</h5>
                                        @if($reservation->status === 'pending')
                                            <span class="badge bg-warning">Pendiente</span>
                                        @elseif($reservation->status === 'confirmed')
                                            <span class="badge bg-info">Confirmada</span>
                                        @elseif($reservation->status === 'completed')
                                            <span class="badge bg-success">Completada</span>
                                        @else
                                            <span class="badge bg-danger">Cancelada</span>
                                        @endif
                                    </div>

                                    <!-- Detalles -->
                                    <p class="text-muted small mb-3">
                                        {{ Str::limit($reservation->service->description, 60) }}
                                    </p>

                                    <div class="mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-calendar-alt text-primary me-2"></i>
                                            <span>{{ $reservation->reservation_date->format('d/m/Y') }}</span>
                                        </div>
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-clock text-info me-2"></i>
                                            <span>{{ $reservation->start_time }} - {{ $reservation->end_time }}</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-dollar-sign text-success me-2"></i>
                                            <strong>${{ number_format($reservation->price, 2) }}</strong>
                                        </div>
                                    </div>

                                    @if($reservation->notes)
                                        <div class="alert alert-light mb-3">
                                            <small><strong>Notas:</strong> {{ $reservation->notes }}</small>
                                        </div>
                                    @endif
                                </div>

                                <div class="card-footer bg-white border-top">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('user.reservations.show', $reservation) }}" 
                                           class="btn btn-sm btn-outline-primary flex-grow-1">
                                            <i class="fas fa-eye me-1"></i> Ver
                                        </a>
                                        @if($reservation->canBeCancelled())
                                            <form action="{{ route('user.reservations.cancel', $reservation) }}" 
                                                  method="POST" style="flex: 1;"
                                                  onsubmit="return confirm('¿Estás seguro de cancelar?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                                    <i class="fas fa-trash me-1"></i> Cancelar
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Paginación -->
                <div class="row mt-4">
                    <div class="col-lg-12">
                        {{ $reservations->links() }}
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-inbox text-muted fa-3x mb-3"></i>
                        <h5>No tienes reservas aún</h5>
                        <p class="text-muted mb-3">Comienza a reservar nuestros servicios</p>
                        <a href="{{ route('user.reservations.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i> Crear Primera Reserva
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    function filterReservations(status) {
        event.preventDefault();
        // Aquí se podría implementar filtro con AJAX
        // Por ahora, es un placeholder para demostrar interactividad
    }
</script>
@endpush
@endsection
