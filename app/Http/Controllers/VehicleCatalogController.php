<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Contracts\View\View;

class VehicleCatalogController extends Controller
{
    public function index(): View
    {
        $vehicles = Vehicle::with(['brand', 'model', 'color', 'photos'])
            ->latest()
            ->paginate(9);

        return view('vehicles.index', compact('vehicles'));
    }

    public function show(Vehicle $vehicle): View
    {
        $vehicle->load(['brand', 'model', 'color', 'photos']);

        $relatedVehicles = Vehicle::with(['brand', 'model'])
            ->whereKeyNot($vehicle->getKey())
            ->latest()
            ->take(3)
            ->get();

        return view('vehicles.show', compact('vehicle', 'relatedVehicles'));
    }
}
