<?php

namespace App\Http\Controllers;

use App\Models\VehicleType;
use Illuminate\Http\Request;

class VehicleTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehicleTypes = VehicleType::all();
        return view('vehicle_types.index', compact('vehicleTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('vehicle_types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:motorcycle,car,truck,other',
            'perjam_pertama' => 'required|integer|min:0',
            'perjam_berikutnya' => 'required|integer|min:0',
            'max_perhari' => 'required|integer|min:0',
        ]);

        VehicleType::create($request->only([
            'jenis',
            'perjam_pertama',
            'perjam_berikutnya',
            'max_perhari',
        ]));

        return redirect()->route('vehicle-types.index')
            ->with('success', 'Vehicle Type saved successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $vehicleType = VehicleType::findOrFail($id);
        return view('vehicle_types.show', compact('vehicleType'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $vehicleType = VehicleType::findOrFail($id);
        return view('vehicle_types.edit', compact('vehicleType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $vehicleType = VehicleType::findOrFail($id);

        $request->validate([
            'jenis' => 'required|in:motorcycle,car,truck,other',
            'perjam_pertama' => 'required|integer|min:0',
            'perjam_berikutnya' => 'required|integer|min:0',
            'max_perhari' => 'required|integer|min:0',
        ]);

        $vehicleType->update($request->only([
            'jenis',
            'perjam_pertama',
            'perjam_berikutnya',
            'max_perhari',
        ]));

        return redirect()->route('vehicle-types.index')
            ->with('success', 'Vehicle Type updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $vehicleType = VehicleType::findOrFail($id);
        $vehicleType->delete();

        return redirect()->route('vehicle-types.index')
            ->with('success', 'Vehicle Type deleted successfully.');
    }
}

