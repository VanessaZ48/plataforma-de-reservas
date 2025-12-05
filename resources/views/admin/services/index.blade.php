@extends('layouts.app')

@section('title', 'Gestionar Servicios')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1><i class="fas fa-briefcase text-primary me-2"></i> Servicios</h1>
                <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus-circle me-2"></i> Nuevo Servicio
                </a>
            </div>
        </div>
    </div>

    <!-- Tabla de servicios -->
    <div class="row">
        <div class="col-lg-12">
            @if($services->count() > 0)
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Descripción</th>
                                        <th>Precio</th>
                                        <th>Duración</th>
                                        <th>Reservas</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($services as $service)
                                        <tr>
                                            <td>
                                                <strong>{{ $service->name }}</strong>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ Str::limit($service->description, 50) }}
                                                </small>
                                            </td>
                                            <td>
                                                <strong class="text-primary">${{ number_format($service->price, 2) }}</strong>
                                            </td>
                                            <td>
                                                {{ $service->duration_minutes }} min
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $service->reservations_count ?? 0 }}</span>
                                            </td>
                                            <td>
                                                @if($service->is_active)
                                                    <span class="badge bg-success">Activo</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactivo</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.services.edit', $service) }}" 
                                                   class="btn btn-sm btn-outline-primary me-2">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @if($service->reservations_count === 0)
                                                    <form action="{{ route('admin.services.destroy', $service) }}" 
                                                          method="POST" style="display: inline;"
                                                          onsubmit="return confirm('¿Eliminar este servicio?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-inbox text-muted fa-3x mb-3"></i>
                        <h5>No hay servicios creados</h5>
                        <p class="text-muted mb-3">Comienza agregando tu primer servicio</p>
                        <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i> Crear Servicio
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
