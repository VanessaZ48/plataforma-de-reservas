<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Service;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    /**
     * Mostrar formulario para crear una nueva reserva (usuario)
     */
    public function create()
    {
        $services = Service::where('is_active', true)
            ->orderBy('name', 'asc')
            ->get();

        return view('user.reservations.create', compact('services'));
    }

    /**
     * Guardar una nueva reserva
     */
    public function store(Request $request)
    {
        // Validar datos
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
        ], [
            'service_id.required' => 'Debe seleccionar un servicio',
            'reservation_date.required' => 'La fecha es obligatoria',
            'reservation_date.after_or_equal' => 'No se puede reservar en fechas pasadas',
            'start_time.required' => 'La hora es obligatoria',
        ]);

        // Obtener el servicio
        $service = Service::findOrFail($validated['service_id']);

        // Calcular hora de fin
        $endTime = date('H:i', strtotime("+{$service->duration_minutes} minutes", strtotime($validated['start_time'])));

        // Verificar disponibilidad
        $existingReservation = Reservation::where('reservation_date', $validated['reservation_date'])
            ->where('service_id', $validated['service_id'])
            ->where('status', '!=', 'cancelled')
            ->whereRaw("(start_time < ? AND end_time > ?)", [$endTime, $validated['start_time']])
            ->exists();

        if ($existingReservation) {
            return back()->with('error', 'Este horario no está disponible. Por favor, intenta con otro horario.')
                ->withInput();
        }

        // Crear la reserva
        Reservation::create([
            'user_id' => auth()->id(),
            'service_id' => $validated['service_id'],
            'reservation_date' => $validated['reservation_date'],
            'start_time' => $validated['start_time'],
            'end_time' => $endTime,
            'price' => $service->price,
            'status' => Reservation::STATUS_PENDING,
        ]);

        return redirect()->route('user.reservations.index')
            ->with('success', 'Reserva creada correctamente. Por favor, espera la confirmación del administrador.');
    }

    /**
     * Listar las reservas del usuario autenticado
     */
    public function userIndex()
    {
        $reservations = Reservation::where('user_id', auth()->id())
            ->orderBy('reservation_date', 'desc')
            ->paginate(10);

        return view('user.reservations.index', compact('reservations'));
    }

    /**
     * Listar todas las reservas (administrador)
     */
    public function adminIndex()
    {
        $reservations = Reservation::with(['user', 'service'])
            ->orderBy('reservation_date', 'desc')
            ->paginate(15);

        return view('admin.reservations.index', compact('reservations'));
    }

    /**
     * Mostrar detalles de una reserva
     */
    public function show(Reservation $reservation)
    {
        // Verificar permisos
        if (auth()->user()->isUser() && $reservation->user_id !== auth()->id()) {
            abort(403, 'No autorizado');
        }

        return view('reservations.show', compact('reservation'));
    }

    /**
     * Cancelar una reserva (usuario)
     */
    public function cancel(Reservation $reservation)
    {
        // Verificar que pertenece al usuario
        if ($reservation->user_id !== auth()->id()) {
            abort(403, 'No autorizado');
        }

        // Verificar que se pueda cancelar
        if (!$reservation->canBeCancelled()) {
            return back()->with('error', 'Esta reserva no puede ser cancelada');
        }

        $reservation->update(['status' => Reservation::STATUS_CANCELLED]);

        return redirect()->route('user.reservations.index')
            ->with('success', 'Reserva cancelada correctamente');
    }

    /**
     * Cambiar el estado de una reserva (administrador)
     */
    public function updateStatus(Request $request, Reservation $reservation)
    {
        // Validar nuevo estado
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $reservation->update(['status' => $validated['status']]);

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Estado de la reserva actualizado');
    }

    /**
     * Obtener horarios disponibles para una fecha (AJAX)
     */
    public function getAvailableSlots(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date|after_or_equal:today',
        ]);

        $service = Service::findOrFail($request->service_id);
        $date = $request->date;

        // Horarios disponibles (cada 30 minutos)
        $slots = [];
        $start = '09:00';
        $end = '19:00';

        for ($time = strtotime($start); $time <= strtotime($end); $time += 1800) {
            $slot = date('H:i', $time);
            $endSlot = date('H:i', $time + ($service->duration_minutes * 60));

            // Verificar si está disponible
            $reserved = Reservation::where('reservation_date', $date)
                ->where('service_id', $service->id)
                ->where('status', '!=', 'cancelled')
                ->whereRaw("(start_time < ? AND end_time > ?)", [$endSlot, $slot])
                ->exists();

            if (!$reserved && $time < strtotime($end)) {
                $slots[] = [
                    'time' => $slot,
                    'display' => $slot . ' - ' . $endSlot,
                ];
            }
        }

        return response()->json($slots);
    }
}
