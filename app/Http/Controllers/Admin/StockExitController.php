<?php

namespace App\Http\Controllers\Admin;

use App\Models\StockExit;
use App\Models\Product;
use App\Http\Requests\StoreStockExitRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class StockExitController extends Controller
{
    public function index(Request $request)
    {
        $exits = StockExit::with(['product', 'user'])
            ->when($request->product_id, fn($q) => $q->byProduct($request->product_id))
            ->when($request->reason,     fn($q) => $q->byReason($request->reason))
            ->when($request->date_from && $request->date_to,
                fn($q) => $q->betweenDates($request->date_from, $request->date_to))
            ->latest('exit_date')
            ->paginate(20)
            ->withQueryString();

        $products    = Product::active()->orderBy('name')->get();
        $reasons     = StockExit::REASONS;
        $totalValue  = $exits->sum('total_price');

        return view('admin.stock-exits.index', compact('exits', 'products', 'reasons', 'totalValue'));
    }

    public function create()
    {
        $products = Product::active()->with('category')
            ->where('quantity', '>', 0)
            ->orderBy('name')
            ->get();
        $reasons = StockExit::REASONS;

        return view('admin.stock-exits.create', compact('products', 'reasons'));
    }

    public function store(StoreStockExitRequest $request)
    {
        try {
            DB::transaction(function () use ($request) {
                StockExit::create(
                    $request->validated() + ['user_id' => auth()->id()]
                );
            });

            return redirect()->route('admin.stock-exits.index')
                ->with('success', 'Sortie de stock enregistrée avec succès.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function show(StockExit $stockExit)
    {
        $stockExit->load(['product', 'user', 'stockMovement']);

        return view('admin.stock-exits.show', compact('stockExit'));
    }

    public function edit(StockExit $stockExit)
    {
        $products = Product::active()->orderBy('name')->get();
        $reasons  = StockExit::REASONS;

        return view('admin.stock-exits.edit', compact('stockExit', 'products', 'reasons'));
    }

    public function update(StoreStockExitRequest $request, StockExit $stockExit)
    {
        try {
            DB::transaction(function () use ($request, $stockExit) {
                $stockExit->update($request->validated());
            });

            return redirect()->route('admin.stock-exits.index')
                ->with('success', 'Sortie de stock mise à jour.');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(StockExit $stockExit)
    {
        try {
            DB::transaction(function () use ($stockExit) {
                $stockExit->delete();
            });

            return redirect()->route('admin.stock-exits.index')
                ->with('success', 'Sortie annulée et stock restauré.');

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }
}