<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('name', 'asc')->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            'duration_minutes' => 'required|integer|min:15|max:480',
        ]);

        Service::create($validated);
        return redirect()->route('admin.services.index')->with('success', 'Servicio creado');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            'duration_minutes' => 'required|integer|min:15|max:480',
        ]);

        $service->update($validated);
        return redirect()->route('admin.services.index')->with('success', 'Servicio actualizado');
    }

    public function destroy(Service $service)
    {
        if ($service->reservations()->count() > 0) {
            return redirect()->route('admin.services.index')
                ->with('error', 'No se puede eliminar, tiene reservas');
        }

        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Servicio eliminado');
    }

    public function toggleActive(Service $service)
    {
        $service->update(['is_active' => !$service->is_active]);
        return response()->json(['success' => true, 'is_active' => $service->is_active]);
    }
}
