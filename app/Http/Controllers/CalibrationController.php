<?php

namespace App\Http\Controllers;

use App\Models\Calibration;
use App\Models\Equipment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalibrationController extends Controller
{
    public function index(Request $request)
    {
        $query = Calibration::with('equipment')->latest('calibration_date');

        if ($result = $request->input('result')) {
            $query->where('result', $result);
        }

        $calibrations = $query->paginate(15)->withQueryString();
        $equipments = Equipment::orderBy('name')->get();

        return view('calibrations.index', compact('calibrations', 'equipments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'equipment_id' => 'required|exists:equipments,id',
            'calibration_date' => 'required|date',
            'due_date' => 'nullable|date',
            'certificate_number' => 'nullable|string|max:255',
            'provider' => 'nullable|string|max:255',
            'result' => 'required|in:lulus,lulus_bersyarat,tidak_lulus',
            'cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $equipment = Equipment::findOrFail($data['equipment_id']);
        if (empty($data['due_date'])) {
            $data['due_date'] = Carbon::parse($data['calibration_date'])
                ->addMonths($equipment->calibration_interval_months)->toDateString();
        }

        Calibration::create($data);

        $equipment->update([
            'last_calibration_date' => $data['calibration_date'],
            'next_calibration_date' => $data['due_date'],
        ]);

        return back()->with('success', 'Data kalibrasi berhasil dicatat dan jadwal berikutnya diperbarui.');
    }

    public function destroy(Calibration $calibration)
    {
        $calibration->delete();
        return back()->with('success', 'Data kalibrasi berhasil dihapus.');
    }
}
