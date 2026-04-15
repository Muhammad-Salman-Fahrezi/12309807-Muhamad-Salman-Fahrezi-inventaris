<?php

namespace App\Http\Controllers;

use App\Models\category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $category = category::all();
        return view('inventaris.category.index', compact('category'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('inventaris.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'divisi' => 'required|in:Sarpas,Tata Usaha,Tefa',
        ], [
            'name.required' => 'The category name field is required.',
            'name.max' => 'The category name field is required.',
            'divisi.required' => 'The divisi Pj field is required.',
            'divisi.in' => 'The selected divisi Pj is invalid.',
        ]);

        category::create([
            'name' => $validated['name'],
            'divisi' => $validated['divisi'],
            'total_items' => 0,
        ]);

        return redirect()->route('category.index')->with('success', 'Category created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(category $category)
    {
        //
        return view('inventaris.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'divisi' => 'required|in:Sarpas,Tata Usaha,Tefa',
        ], [
            'name.required' => 'Nama kategori harus diisi.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'divisi.required' => 'Pilih divisi terlebih dahulu.',
            'divisi.in' => 'Divisi yang dipilih tidak valid.',
        ]);

        $category->update([
            'name' => $validated['name'],
            'divisi' => $validated['divisi'],
            'total_items' => $category->total_items,
        ]);

        return redirect()->route('category.index')->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(category $category)
    {
        //
    }
}
