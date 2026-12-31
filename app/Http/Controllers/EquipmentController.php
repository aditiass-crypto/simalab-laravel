<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Location;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipment::with(['category', 'location']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'ilike', "%{$search}%")
                  ->orWhere('name', 'ilike', "%{$search}%")
                  ->orWhere('brand', 'ilike', "%{$search}%")
                  ->orWhere('serial_number', 'ilike', "%{$search}%");
            });
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($locationId = $request->input('location_id')) {
            $query->where('location_id', $locationId);
        }

        if ($condition = $request->input('condition')) {
            $query->where('condition', $condition);
        }

        $equipments = $query->orderBy('name')->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('equipments.index', compact('equipments', 'categories', 'locations'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        return view('equipments.create', compact('categories', 'locations'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $equipment = Equipment::create($data);

        return redirect()->route('equipments.show', $equipment)
            ->with('success', 'Data alat laboratorium berhasil ditambahkan.');
    }

    public function show(Equipment $equipment)
    {
        $equipment->load(['category', 'location', 'maintenances', 'calibrations']);
        return view('equipments.show', compact('equipment'));
    }

    public function edit(Equipment $equipment)
    {
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        return view('equipments.edit', compact('equipment', 'categories', 'locations'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        $data = $this->validateData($request, $equipment->id);
        $equipment->update($data);

        return redirect()->route('equipments.show', $equipment)
            ->with('success', 'Data alat laboratorium berhasil diperbarui.');
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->delete();
        return redirect()->route('equipments.index')
            ->with('success', 'Data alat laboratorium berhasil dihapus.');
    }

    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'code' => 'required|string|max:50|unique:equipments,code' . ($ignoreId ? ",{$ignoreId}" : ''),
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'condition' => 'required|in:baik,rusak_ringan,rusak_berat,dalam_perbaikan,tidak_aktif',
            'status' => 'required|in:aktif,nonaktif,dipinjam',
            'calibration_interval_months' => 'required|integer|min:1|max:120',
            'last_calibration_date' => 'nullable|date',
            'next_calibration_date' => 'nullable|date',
            'maintenance_interval_months' => 'required|integer|min:1|max:120',
            'last_maintenance_date' => 'nullable|date',
            'next_maintenance_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);
    }
}
