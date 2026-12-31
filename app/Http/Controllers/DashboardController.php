<?php

namespace App\Http\Controllers;

use App\Models\Calibration;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Location;
use App\Models\Maintenance;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $soon = $today->copy()->addDays(30);

        $stats = [
            'total_equipment' => Equipment::count(),
            'condition_good' => Equipment::where('condition', 'baik')->count(),
            'need_attention' => Equipment::whereIn('condition', ['rusak_ringan', 'rusak_berat', 'dalam_perbaikan'])->count(),
            'calibration_overdue' => Equipment::whereNotNull('next_calibration_date')->whereDate('next_calibration_date', '<', $today)->count(),
            'calibration_soon' => Equipment::whereNotNull('next_calibration_date')->whereBetween('next_calibration_date', [$today, $soon])->count(),
            'maintenance_overdue' => Equipment::whereNotNull('next_maintenance_date')->whereDate('next_maintenance_date', '<', $today)->count(),
            'total_categories' => Category::count(),
            'total_locations' => Location::count(),
        ];

        $conditionCounts = Equipment::selectRaw('condition, count(*) as total')
            ->groupBy('condition')
            ->pluck('total', 'condition')
            ->toArray();

        $dueCalibrations = Equipment::with(['category', 'location'])
            ->whereNotNull('next_calibration_date')
            ->whereDate('next_calibration_date', '<=', $soon)
            ->orderBy('next_calibration_date')
            ->limit(8)
            ->get();

        $dueMaintenances = Equipment::with(['category', 'location'])
            ->whereNotNull('next_maintenance_date')
            ->whereDate('next_maintenance_date', '<=', $soon)
            ->orderBy('next_maintenance_date')
            ->limit(8)
            ->get();

        $recentMaintenances = Maintenance::with('equipment')
            ->latest('maintenance_date')
            ->limit(5)
            ->get();

        $recentCalibrations = Calibration::with('equipment')
            ->latest('calibration_date')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'stats',
            'conditionCounts',
            'dueCalibrations',
            'dueMaintenances',
            'recentMaintenances',
            'recentCalibrations'
        ));
    }
}
