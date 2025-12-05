@extends('layouts.app')

@section('title', 'Detalles de Reserva')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="card-title mb-0">
                            <i class="fas fa-calendar-check text-primary me-2"></i> Detalles de Reserva
                        </h2>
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
                </div>

                <div class="card-body p-4">
                    <!-- Información del Servicio -->
                    <div class="mb-4">
                        <h5 class="mb-3">
                            <i class="fas fa-briefcase text-primary me-2"></i> Servicio
                        </h5>
                        <div class="bg-light p-3 rounded">
                            <h6 class="mb-1">{{ $reservation->service->name }}</h6>
                            <p class="text-muted mb-2">{{ $reservation->service->description }}</p>
                            <div class="d-flex gap-3">
                                <span><strong>Duración:</strong> {{ $reservation->service->duration_minutes }} minutos</span>
                                <span><strong>Precio:</strong> ${{ number_format($reservation->price, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Información de la Reserva -->
                    <div class="mb-4">
                        <h5 class="mb-3">
                            <i class="fas fa-info-circle text-info me-2"></i> Información de la Reserva
                        </h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Fecha</small>
                                <p class="h6 mb-0">
                                    <i class="fas fa-calendar-alt me-2 text-primary"></i>
                                    {{ $reservation->reservation_date->format('l, d \\d\\e F \\d\\e Y', 'es') }}
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Hora</small>
                                <p class="h6 mb-0">
                                    <i class="fas fa-clock me-2 text-info"></i>
                                    {{ $reservation->start_time }} - {{ $reservation->end_time }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Información del Cliente -->
                    <div class="mb-4">
                        <h5 class="mb-3">
                            <i class="fas fa-user text-success me-2"></i> Información del Cliente
                        </h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Nombre</small>
                                <p class="h6 mb-0">{{ $reservation->user->name }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Correo</small>
                                <p class="h6 mb-0">{{ $reservation->user->email }}</p>
                            </div>
                            @if($reservation->user->phone)
                                <div class="col-md-6 mb-3">
                                    <small class="text-muted">Teléfono</small>
                                    <p class="h6 mb-0">{{ $reservation->user->phone }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($reservation->notes)
                        <hr>
                        <div class="mb-4">
                            <h5 class="mb-3">
                                <i class="fas fa-sticky-note text-warning me-2"></i> Notas
                            </h5>
                            <div class="alert alert-light">
                                {{ $reservation->notes }}
                            </div>
                        </div>
                    @endif

                    <hr>

                    <!-- Información de Auditoría -->
                    <div class="mb-4">
                        <h5 class="mb-3">
                            <i class="fas fa-history text-secondary me-2"></i> Información del Sistema
                        </h5>
                        <div class="row text-muted" style="font-size: 0.9rem;">
                            <div class="col-md-6">
                                <p class="mb-1">
                                    <strong>Creada:</strong><br>
                                    {{ $reservation->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1">
                                    <strong>Última actualización:</strong><br>
                                    {{ $reservation->updated_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Acciones -->
                    <div class="d-flex gap-2 mt-4">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary flex-grow-1">
                                <i class="fas fa-arrow-left me-2"></i> Volver
                            </a>
                        @else
                            <a href="{{ route('user.reservations.index') }}" class="btn btn-secondary flex-grow-1">
                                <i class="fas fa-arrow-left me-2"></i> Volver
                            </a>
                            
                            @if($reservation->canBeCancelled())
                                <form action="{{ route('user.reservations.cancel', $reservation) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger flex-grow-1"
                                            onclick="return confirm('¿Estás seguro de cancelar esta reserva?')">
                                        <i class="fas fa-trash me-2"></i> Cancelar Reserva
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
