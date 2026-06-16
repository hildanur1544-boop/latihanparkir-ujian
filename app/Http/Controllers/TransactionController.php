<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Transaction;
use App\Models\VehicleType;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('vehicleType', 'location')->get();
        $locations = Location::all();
        $vehicleTypes = VehicleType::all();

        return view('transactions.index', compact('transactions', 'locations', 'vehicleTypes'));
    }

    public function create()
    {
        $locations = Location::all();
        $vehicleTypes = VehicleType::all();

        return view('transactions.create', compact('locations', 'vehicleTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_lokasi' => 'required|exists:locations,id',
            'no_tiket' => 'required|string|max:255',
            'no_polisi' => 'required|string|max:15',
            'id_jenis' => 'required|exists:vehicle_types,id',
            'masuk' => 'required|date',
            'keluar' => 'required|date|after:masuk',
        ]);

        $masuk = Carbon::parse($request->input('masuk'));
        $keluar = Carbon::parse($request->input('keluar'));
        $minutes = max(1, $masuk->diffInMinutes($keluar));
        $totalHours = (int) ceil($minutes / 60);

        $vehicleType = VehicleType::findOrFail($request->input('id_jenis'));
        $totalBayar = $this->calculateParkingFee(
            $totalHours,
            $vehicleType->perjam_pertama,
            $vehicleType->perjam_berikutnya,
            $vehicleType->max_perhari
        );

        Transaction::create([
            'id_lokasi' => $request->input('id_lokasi'),
            'no_tiket' => $request->input('no_tiket'),
            'no_polisi' => $request->input('no_polisi'),
            'id_jenis' => $request->input('id_jenis'),
            'masuk' => $masuk,
            'keluar' => $keluar,
            'perjam_pertama' => $vehicleType->perjam_pertama,
            'perjam_berikutnya' => $vehicleType->perjam_berikutnya,
            'max_perhari' => $vehicleType->max_perhari,
            'total_jam' => $totalHours,
            'total_bayar' => $totalBayar,
        ]);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction saved successfully. Total bayar: Rp ' . number_format($totalBayar, 0, ',', '.'));
    }

    private function calculateParkingFee(int $hours, int $firstRate, int $nextRate, int $maxDaily): int
    {
        if ($hours <= 24) {
            $total = $firstRate + $nextRate * max(0, $hours - 1);
            return min($total, $maxDaily);
        }

        $days = intdiv($hours, 24);
        $dailyCharge = (int) ceil($maxDaily * 0.6);
        return $dailyCharge * max(1, $days);
    }
}
