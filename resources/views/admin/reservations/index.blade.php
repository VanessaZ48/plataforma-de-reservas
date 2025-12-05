@extends('layouts.app')

@section('title', 'Gestionar Reservas')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-lg-12">
            <h1><i class="fas fa-calendar-check text-primary me-2"></i> Gestión de Reservas</h1>
        </div>
    </div>

    <!-- Tabla de reservas -->
    <div class="row">
        <div class="col-lg-12">
            @if($reservations->count() > 0)
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Cliente</th>
                                        <th>Servicio</th>
                                        <th>Fecha</th>
                                        <th>Hora</th>
                                        <th>Precio</th>
                                        <th>Estado Actual</th>
                                        <th>Cambiar Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reservations as $reservation)
                                        <tr>
                                            <td>
                                                <strong>{{ $reservation->user->name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $reservation->user->email }}</small>
                                            </td>
                                            <td>{{ $reservation->service->name }}</td>
                                            <td>{{ $reservation->reservation_date->format('d/m/Y') }}</td>
                                            <td>{{ $reservation->start_time }}</td>
                                            <td>
                                                <strong class="text-primary">${{ number_format($reservation->price, 2) }}</strong>
                                            </td>
                                            <td>
                                                @if($reservation->status === 'pending')
                                                    <span class="badge bg-warning">Pendiente</span>
                                                @elseif($reservation->status === 'confirmed')
                                                    <span class="badge bg-info">Confirmada</span>
                                                @elseif($reservation->status === 'completed')
                                                    <span class="badge bg-success">Completada</span>
                                                @else
                                                    <span class="badge bg-danger">Cancelada</span>
                                                @endif
                                            </td>
                                            <td>
                                                <form action="{{ route('admin.reservations.update-status', $reservation) }}" 
                                                      method="POST">
                                                    @csrf
                                                    <select name="status" class="form-select form-select-sm"
                                                            onchange="this.form.submit()">
                                                        <option value="pending" @if($reservation->status === 'pending') selected @endif>
                                                            Pendiente
                                                        </option>
                                                        <option value="confirmed" @if($reservation->status === 'confirmed') selected @endif>
                                                            Confirmar
                                                        </option>
                                                        <option value="completed" @if($reservation->status === 'completed') selected @endif>
                                                            Completada
                                                        </option>
                                                        <option value="cancelled" @if($reservation->status === 'cancelled') selected @endif>
                                                            Cancelar
                                                        </option>
                                                    </select>
                                                </form>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.reservations.show', $reservation) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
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
                        <h5>No hay reservas</h5>
                        <p class="text-muted">Las reservas de clientes aparecerán aquí</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
