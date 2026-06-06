<?php

namespace App\Http\Controllers\Admin;

use App\Models\StockEntry;
use App\Models\Product;
use App\Models\Supplier;
use App\Http\Requests\StoreStockEntryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class StockEntryController extends Controller
{
    public function index(Request $request)
    {
        $entries = StockEntry::with(['product', 'supplier', 'user'])
            ->when($request->product_id,  fn($q) => $q->byProduct($request->product_id))
            ->when($request->supplier_id, fn($q) => $q->bySupplier($request->supplier_id))
            ->when($request->date_from && $request->date_to,
                fn($q) => $q->betweenDates($request->date_from, $request->date_to))
            ->latest('entry_date')
            ->paginate(20)
            ->withQueryString();

        $products  = Product::active()->orderBy('name')->get();
        $suppliers = Supplier::active()->orderBy('name')->get();
        $totalValue = $entries->sum('total_price');

        return view('admin.stock-entries.index', compact('entries', 'products', 'suppliers', 'totalValue'));
    }

    public function create()
    {
        $products  = Product::active()->with('category')->orderBy('name')->get();
        $suppliers = Supplier::active()->orderBy('name')->get();

        return view('admin.stock-entries.create', compact('products', 'suppliers'));
    }

    public function store(StoreStockEntryRequest $request)
    {
        try {
            DB::transaction(function () use ($request) {
                StockEntry::create(
                    $request->validated() + ['user_id' => auth()->id()]
                );
            });

            return redirect()->route('admin.stock-entries.index')
                ->with('success', 'Entrée de stock enregistrée avec succès.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    public function show(StockEntry $stockEntry)
    {
        $stockEntry->load(['product', 'supplier', 'user', 'stockMovement']);

        return view('admin.stock-entries.show', compact('stockEntry'));
    }

    public function edit(StockEntry $stockEntry)
    {
        $products  = Product::active()->orderBy('name')->get();
        $suppliers = Supplier::active()->orderBy('name')->get();

        return view('admin.stock-entries.edit', compact('stockEntry', 'products', 'suppliers'));
    }

    public function update(StoreStockEntryRequest $request, StockEntry $stockEntry)
    {
        try {
            DB::transaction(function () use ($request, $stockEntry) {
                $stockEntry->update($request->validated());
            });

            return redirect()->route('admin.stock-entries.index')
                ->with('success', 'Entrée de stock mise à jour.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    public function destroy(StockEntry $stockEntry)
    {
        try {
            DB::transaction(function () use ($stockEntry) {
                $stockEntry->delete();
            });

            return redirect()->route('admin.stock-entries.index')
                ->with('success', 'Entrée annulée et stock ajusté.');

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }
}