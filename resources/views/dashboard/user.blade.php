@extends('layouts.app')

@section('title', 'Mi Dashboard')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm bg-gradient">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="card-title mb-1">
                                <i class="fas fa-wave-square text-primary"></i> Bienvenido, {{ auth()->user()->name }}
                            </h1>
                            <p class="text-muted mb-0">Aquí puedes gestionar tus reservas</p>
                        </div>
                        <a href="{{ route('user.reservations.create') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus-circle me-2"></i> Nueva Reserva
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Total de Reservas</p>
                            <h3 class="mb-0 text-primary">{{ $stats['total_reservations'] }}</h3>
                        </div>
                        <i class="fas fa-calendar-check text-primary fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Reservas Completadas</p>
                            <h3 class="mb-0 text-success">{{ $stats['completed_reservations'] }}</h3>
                        </div>
                        <i class="fas fa-check-circle text-success fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Reservas Pendientes</p>
                            <h3 class="mb-0 text-warning">{{ $stats['pending_reservations'] }}</h3>
                        </div>
                        <i class="fas fa-clock text-warning fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Próximas Reservas -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calendar text-primary me-2"></i> Próximas Reservas
                    </h5>
                </div>
                <div class="card-body">
                    @if($upcomingReservations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Servicio</th>
                                        <th>Fecha</th>
                                        <th>Hora</th>
                                        <th>Precio</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($upcomingReservations as $reservation)
                                        <tr>
                                            <td>
                                                <strong>{{ $reservation->service->name }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    {{ Str::limit($reservation->service->description, 40) }}
                                                </small>
                                            </td>
                                            <td>{{ $reservation->reservation_date->format('d/m/Y') }}</td>
                                            <td>{{ $reservation->start_time }} - {{ $reservation->end_time }}</td>
                                            <td><strong>${{ number_format($reservation->price, 2) }}</strong></td>
                                            <td>
                                                @if($reservation->status === 'pending')
                                                    <span class="badge bg-warning">Pendiente</span>
                                                @elseif($reservation->status === 'confirmed')
                                                    <span class="badge bg-info">Confirmada</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($reservation->status) }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('user.reservations.show', $reservation) }}" 
                                                   class="btn btn-sm btn-outline-primary me-2">
                                                    <i class="fas fa-eye"></i> Ver
                                                </a>
                                                @if($reservation->canBeCancelled())
                                                    <form action="{{ route('user.reservations.cancel', $reservation) }}" 
                                                          method="POST" style="display: inline;"
                                                          onsubmit="return confirm('¿Estás seguro de cancelar esta reserva?');">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="fas fa-trash"></i> Cancelar
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle me-2"></i> 
                            No tienes reservas próximas. 
                            <a href="{{ route('user.reservations.create') }}">Crea una ahora</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Reservas Pasadas -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history text-secondary me-2"></i> Reservas Completadas
                    </h5>
                </div>
                <div class="card-body">
                    @if($pastReservations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Servicio</th>
                                        <th>Fecha</th>
                                        <th>Precio</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pastReservations as $reservation)
                                        <tr class="text-muted">
                                            <td>{{ $reservation->service->name }}</td>
                                            <td>{{ $reservation->reservation_date->format('d/m/Y') }}</td>
                                            <td>${{ number_format($reservation->price, 2) }}</td>
                                            <td>
                                                @if($reservation->status === 'completed')
                                                    <span class="badge bg-success">Completada</span>
                                                @elseif($reservation->status === 'cancelled')
                                                    <span class="badge bg-danger">Cancelada</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($reservation->status) }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">No tienes reservas completadas aún.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
