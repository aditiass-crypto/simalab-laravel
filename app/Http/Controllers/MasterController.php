<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Location;
use Illuminate\Http\Request;

class MasterController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('equipments')->orderBy('name')->get();
        $locations = Location::withCount('equipments')->orderBy('name')->get();
        return view('master.index', compact('categories', 'locations'));
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:20|unique:categories,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        Category::create($data);
        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->equipments()->exists()) {
            return back()->with('error', 'Kategori masih digunakan oleh alat laboratorium.');
        }
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function storeLocation(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'building' => 'nullable|string|max:255',
            'pic_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);
        Location::create($data);
        return back()->with('success', 'Lokasi laboratorium berhasil ditambahkan.');
    }

    public function destroyLocation(Location $location)
    {
        if ($location->equipments()->exists()) {
            return back()->with('error', 'Lokasi masih digunakan oleh alat laboratorium.');
        }
        $location->delete();
        return back()->with('success', 'Lokasi berhasil dihapus.');
    }
}
