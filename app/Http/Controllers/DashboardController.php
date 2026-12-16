<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;

class DashboardController extends Controller
{
    public function index()
    {
        $total = Equipment::count();
        $active = Equipment::where('is_active', true)->count();

        return view('dashboard.index', [
            'total' => $total,
            'active' => $active,
            'inactive' => $total - $active,
            'categoryCount' => Category::count(),
            'perCategory' => Category::withCount('equipment')->orderByDesc('equipment_count')->orderBy('name')->get(),
            'recent' => Equipment::with('category')->latest('id')->limit(5)->get(),
        ]);
    }
}
