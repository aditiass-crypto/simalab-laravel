<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Maintenance;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Maintenance::with('equipment')->latest('maintenance_date');

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        $maintenances = $query->paginate(15)->withQueryString();
        $equipments = Equipment::orderBy('name')->get();

        return view('maintenances.index', compact('maintenances', 'equipments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'equipment_id' => 'required|exists:equipments,id',
            'maintenance_date' => 'required|date',
            'type' => 'required|in:preventif,korektif,inspeksi',
            'technician' => 'nullable|string|max:255',
            'description' => 'required|string',
            'cost' => 'nullable|numeric|min:0',
            'condition_after' => 'required|in:baik,rusak_ringan,rusak_berat,dalam_perbaikan,tidak_aktif',
            'status' => 'required|in:selesai,proses,dijadwalkan',
            'next_due_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $maintenance = Maintenance::create($data);

        // Auto-update equipment condition and maintenance dates
        $equipment = $maintenance->equipment;
        $nextDue = $data['next_due_date'] ?? Carbon::parse($data['maintenance_date'])
            ->addMonths($equipment->maintenance_interval_months)->toDateString();

        $equipment->update([
            'condition' => $data['condition_after'],
            'last_maintenance_date' => $data['maintenance_date'],
            'next_maintenance_date' => $nextDue,
        ]);

        return back()->with('success', 'Riwayat perawatan berhasil dicatat dan kondisi alat diperbarui.');
    }

    public function destroy(Maintenance $maintenance)
    {
        $maintenance->delete();
        return back()->with('success', 'Riwayat perawatan berhasil dihapus.');
    }
}
