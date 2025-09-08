<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class SubcategoryController extends Controller
{
    public function index()
    {
        $subcategories = Subcategory::withCount('evaluations')->get();
        return view('admin.subcategories.index', compact('subcategories'));
    }

    public function create()
    {
        return view('admin.subcategories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'max_score' => 'required|integer|min:1|max:100',
            'active' => 'boolean'
        ]);

        Subcategory::create([
            'name' => $request->name,
            'description' => $request->description,
            'max_score' => $request->max_score,
            'active' => $request->has('active')
        ]);

        return redirect()->route('admin.subcategories.index')
            ->with('success', 'Subcategoría creada exitosamente');
    }

    public function edit(Subcategory $subcategory)
    {
        return view('admin.subcategories.edit', compact('subcategory'));
    }

    public function update(Request $request, Subcategory $subcategory)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'max_score' => 'required|integer|min:1|max:100',
            'active' => 'boolean'
        ]);

        $subcategory->update([
            'name' => $request->name,
            'description' => $request->description,
            'max_score' => $request->max_score,
            'active' => $request->has('active')
        ]);

        return redirect()->route('admin.subcategories.index')
            ->with('success', 'Subcategoría actualizada exitosamente');
    }

    public function destroy(Subcategory $subcategory)
    {
        if ($subcategory->evaluations()->count() > 0) {
            return redirect()->route('admin.subcategories.index')
                ->with('error', 'No se puede eliminar la subcategoría porque tiene evaluaciones asociadas');
        }

        $subcategory->delete();
        return redirect()->route('admin.subcategories.index')
            ->with('success', 'Subcategoría eliminada exitosamente');
    }
}

