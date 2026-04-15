<?php

namespace App\Http\Controllers;

use App\Models\item;
use Illuminate\Http\Request;    
use App\Models\category;
use App\Exports\ItemsExport;
use Maatwebsite\Excel\Facades\Excel;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        $items = \App\Models\Item::with([
            'category',
            'lendings' => function ($q) {
                $q->where('returned', false);
            }
        ])
        ->withSum(['lendings as lending_total' => function ($q) {
            $q->where('returned', false);
        }], 'total') 

        ->withCount(['lendings as lending_count' => function ($q) {
            $q->where('returned', false);
        }])

        ->get();

        if ($user->role == 'admin') {
            return view('inventaris.item.index', compact('items'));
        } else {
            return view('inventaris.item.itemoperator', compact('items'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category = category::select('id', 'name')->get();
        return view('inventaris.item.create', compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:100',
            'total' => 'required|integer|min:0',
        ], [
            'category_id.required' => 'Pilih kategori terlebih dahulu.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'name.required' => 'Nama item harus diisi.',
            'name.max' => 'Nama item maksimal 100 karakter.',
            'total.required' => 'Jumlah total harus diisi.',
            'total.integer' => 'Jumlah total harus berupa angka.',
            'total.min' => 'Jumlah total minimal 0.',
        ]);

        Item::create($validated);
        category::findOrFail($validated['category_id'])->increment('total_item');

        return redirect()->route('item.index')->with('success', 'Item created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(item $item)
    {
        $item->load(['category:id,name']);
        return view('inventaris.admin.items.show', compact('items'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(item $item)
    {
        
        $category = category::select('id', 'name')->get();
        return view('inventaris.item.edit', compact('item', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, item $item)
    {

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:100',
            'total' => 'required|integer|min:0',
            'repair' => 'required|integer|min:0|lte:total',
        ], [
            'category_id.required' => 'Pilih kategori terlebih dahulu.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'name.required' => 'Nama item harus diisi.',
            'name.max' => 'Nama item maksimal 100 karakter.',
            'total.required' => 'Jumlah total harus diisi.',
            'total.integer' => 'Jumlah total harus berupa angka.',
            'total.min' => 'Jumlah total minimal 0.',
            'repair.lte' => 'Jumlah repair tidak boleh lebih dari total items.',
        ]);

        if ($item->category_id !== $validated['category_id']) {
            category::find($item->category_id)?->decrement('total_item');
            category::findOrFail($validated['category_id'])->increment('total_item');
        }

        $item->update($validated);

        return redirect()->route('item.index')->with('success', 'Item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(item $item)
    {
        //
    }

    public function exportExcel()
    {
        return Excel::download(new ItemsExport, 'Data_Items_'.date('Y-m-d').'.xlsx');
    }
}
