<?php

namespace App\Http\Controllers\Admin; // ← hada li kan khasso ytbdal

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Http\Requests\StoreProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with(['category', 'supplier'])
            ->when($request->search,      fn($q) => $q->search($request->search))
            ->when($request->category_id, fn($q) => $q->byCategory($request->category_id))
            ->when($request->supplier_id, fn($q) => $q->bySupplier($request->supplier_id))
            ->when($request->status === 'low',  fn($q) => $q->lowStock())
            ->when($request->status === 'out',  fn($q) => $q->outOfStock())
            ->when($request->status === 'active', fn($q) => $q->active())
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $categories = Category::active()->orderBy('name')->get();
        $suppliers  = Supplier::active()->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'suppliers'));
    }

    public function create()
    {
        $categories = Category::active()->orderBy('name')->get();
        $suppliers  = Supplier::active()->orderBy('name')->get();

        return view('admin.products.create', compact('categories', 'suppliers'));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $data['active'] = $request->boolean('active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit créé avec succès.');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'supplier']);
        $movements = $product->stockMovements()->with('user')->paginate(15);

        return view('admin.products.show', compact('product', 'movements'));
    }

    public function edit(Product $product)
    {
        $categories = Category::active()->orderBy('name')->get();
        $suppliers  = Supplier::active()->orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(StoreProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $data['active'] = $request->boolean('active');

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit mis à jour.');
    }

    public function destroy(Product $product)
    {
        if ($product->stockEntries()->exists() || $product->stockExits()->exists()) {
            return back()->with('error', 'Impossible de supprimer : ce produit a des mouvements de stock.');
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit supprimé.');
    }

    public function getStock(Product $product)
    {
        return response()->json([
            'quantity'      => $product->quantity,
            'stock_status'  => $product->stock_status,
            'selling_price' => $product->selling_price,
            'unit'          => $product->unit,
        ]);
    }
}