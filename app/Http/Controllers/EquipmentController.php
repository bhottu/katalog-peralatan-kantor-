<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipmentController extends Controller
{
    /** Halaman daftar (data dimuat via JS dari /api/equipment). */
    public function index()
    {
        return view('equipment.index');
    }

    /** Endpoint REST API: daftar peralatan (JSON). */
    public function list(): JsonResponse
    {
        $data = Equipment::with('category:id,name')->orderBy('id', 'desc')->get()
            ->map(fn (Equipment $e) => [
                'id' => $e->id,
                'code' => $e->code,
                'name' => $e->name,
                'category' => $e->category->name,
                'is_active' => $e->is_active,
                'edit_url' => route('equipment.edit', $e),
                'delete_url' => route('equipment.destroy', $e),
            ]);

        return response()->json(['data' => $data]);
    }

    public function create()
    {
        return view('equipment.form', [
            'equipment' => new Equipment(['is_active' => true]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Equipment::create($this->validated($request));

        return redirect()->route('equipment.index')->with('success', 'Peralatan berhasil ditambahkan.');
    }

    public function edit(Equipment $equipment)
    {
        return view('equipment.form', [
            'equipment' => $equipment,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Equipment $equipment)
    {
        $equipment->update($this->validated($request, $equipment));

        return redirect()->route('equipment.index')->with('success', 'Peralatan berhasil diperbarui.');
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->delete();

        return redirect()->route('equipment.index')->with('success', 'Peralatan berhasil dihapus.');
    }

    private function validated(Request $request, ?Equipment $equipment = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('equipment', 'code')->ignore($equipment?->id)],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'is_active' => ['required', 'boolean'],
        ], [
            'code.required' => 'Kode wajib diisi.',
            'code.unique' => 'Kode sudah dipakai peralatan lain.',
            'name.required' => 'Nama wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'is_active.required' => 'Status wajib dipilih.',
        ]);
        $data['is_active'] = (bool) $data['is_active'];

        return $data;
    }
}
