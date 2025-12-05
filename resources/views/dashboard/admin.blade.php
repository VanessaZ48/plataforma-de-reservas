@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm bg-gradient">
                <div class="card-body p-4">
                    <h1 class="card-title mb-1">
                        <i class="fas fa-tachometer-alt text-primary"></i> Panel de Control
                    </h1>
                    <p class="text-muted mb-0">Gestión general del negocio</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas principales -->
    <div class="row mb-4">
        <div class="col-md-6 col-lg-3">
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
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Usuarios Activos</p>
                            <h3 class="mb-0 text-info">{{ $stats['total_users'] }}</h3>
                        </div>
                        <i class="fas fa-users text-info fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Servicios</p>
                            <h3 class="mb-0 text-success">{{ $stats['total_services'] }}</h3>
                        </div>
                        <i class="fas fa-list text-success fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Pendientes</p>
                            <h3 class="mb-0 text-warning">{{ $stats['pending_count'] }}</h3>
                        </div>
                        <i class="fas fa-hourglass-half text-warning fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas del mes -->
    <div class="row mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">
                        <i class="fas fa-calendar-day text-primary me-2"></i> Este Mes
                    </p>
                    <h4 class="mb-0 text-primary">{{ $stats['reservations_this_month'] }} reservas</h4>
                    <small class="text-muted">Ingresos: ${{ number_format($stats['income_this_month'], 2) }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <p class="text-muted mb-2">
                        <i class="fas fa-star text-warning me-2"></i> Servicio Favorito
                    </p>
                    @if($topService)
                        <h5 class="mb-1">{{ $topService->name }}</h5>
                        <small class="text-muted">{{ $topService->reservations_count }} reservas</small>
                    @else
                        <p class="text-muted mb-0">Sin datos</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <!-- Gráfico de Reservas -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line text-primary me-2"></i> Reservas por Mes
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="reservationChart" height="80"></canvas>
                </div>
            </div>
        </div>

        <!-- Acceso rápido -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt text-warning me-2"></i> Acceso Rápido
                    </h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-primary btn-sm d-block mb-2">
                        <i class="fas fa-cogs me-2"></i> Gestionar Servicios
                    </a>
                    <a href="{{ route('admin.services.create') }}" class="btn btn-outline-success btn-sm d-block mb-2">
                        <i class="fas fa-plus me-2"></i> Crear Servicio
                    </a>
                    <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-info btn-sm d-block">
                        <i class="fas fa-list-check me-2"></i> Ver Todas las Reservas
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Reservas pendientes -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-exclamation-circle text-warning me-2"></i> Reservas Pendientes
                    </h5>
                    <a href="{{ route('admin.reservations.index') }}" class="btn btn-sm btn-outline-secondary">
                        Ver todas
                    </a>
                </div>
                <div class="card-body">
                    @if($pendingReservations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Cliente</th>
                                        <th>Servicio</th>
                                        <th>Fecha</th>
                                        <th>Hora</th>
                                        <th>Precio</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingReservations as $reservation)
                                        <tr>
                                            <td>
                                                <strong>{{ $reservation->user->name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $reservation->user->email }}</small>
                                            </td>
                                            <td>{{ $reservation->service->name }}</td>
                                            <td>{{ $reservation->reservation_date->format('d/m/Y') }}</td>
                                            <td>{{ $reservation->start_time }}</td>
                                            <td><strong>${{ number_format($reservation->price, 2) }}</strong></td>
                                            <td>
                                                <form action="{{ route('admin.reservations.update-status', $reservation) }}" 
                                                      method="POST" style="display: inline;">
                                                    @csrf
                                                    <select name="status" class="form-select form-select-sm d-inline" 
                                                            style="width: auto;"
                                                            onchange="this.form.submit()">
                                                        <option value="pending" selected>Pendiente</option>
                                                        <option value="confirmed">Confirmar</option>
                                                        <option value="completed">Completada</option>
                                                        <option value="cancelled">Cancelar</option>
                                                    </select>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-success mb-0">
                            <i class="fas fa-check-circle me-2"></i> 
                            Todas las reservas están confirmadas o completadas. ¡Excelente!
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Gráfico de reservas mensuales
    const ctx = document.getElementById('reservationChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData['months']) !!},
            datasets: [{
                label: 'Reservas',
                data: {!! json_encode($chartData['counts']) !!},
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 6,
                pointBackgroundColor: '#667eea',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        usePointStyle: true,
                        padding: 15,
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection
