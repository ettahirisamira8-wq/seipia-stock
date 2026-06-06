<?php

namespace App\Http\Controllers\Admin;

use App\Models\Supplier;
use App\Http\Requests\StoreSupplierRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $suppliers = Supplier::withCount('stockEntries')
            ->when($request->search, fn($q) => $q->search($request->search))
            ->when($request->status !== null, fn($q) => $q->where('active', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('admin.suppliers.create');
    }

    public function store(StoreSupplierRequest $request)
    {
        Supplier::create($request->validated() + ['active' => $request->boolean('active')]);

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'Fournisseur ajouté avec succès.');
    }

    public function show(Supplier $supplier)
    {
        $supplier->load('products');
        $entries = $supplier->stockEntries()->with('product')->latest()->paginate(10);
        $totalValue = $supplier->stockEntries()->sum('total_price');

        return view('admin.suppliers.show', compact('supplier', 'entries', 'totalValue'));
    }

    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.edit', compact('supplier'));
    }

    public function update(StoreSupplierRequest $request, Supplier $supplier)
    {
        $supplier->update($request->validated() + ['active' => $request->boolean('active')]);

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'Fournisseur mis à jour.');
    }

    public function destroy(Supplier $supplier)
    {
        if (! $supplier->isDeletable()) {
            return back()->with('error', "Impossible de supprimer : ce fournisseur a des entrées de stock liées.");
        }

        $supplier->delete();

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'Fournisseur supprimé.');
    }
}