<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\StockEntry;
use App\Models\StockExit;
use App\Models\StockMovement;
use App\Models\Category;
use App\Models\Supplier;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::active()->count();
        $totalCategories = Category::active()->count();
        $totalSuppliers = Supplier::active()->count();

        $lowStockCount = Product::active()->lowStock()->count();
        $outOfStockCount = Product::active()->outOfStock()->count();

        $totalStockValue = Product::active()
            ->selectRaw('SUM(quantity * purchase_price) as total')
            ->value('total') ?? 0;

        $entriesThisMonth = StockEntry::thisMonth()->sum('total_price');
        $exitsThisMonth = StockExit::thisMonth()->sum('total_price');

        $lowStockProducts = Product::with('category')
            ->active()
            ->lowStock()
            ->orderBy('quantity')
            ->take(10)
            ->get();

        $recentMovements = StockMovement::with(['product', 'user'])
            ->latest()
            ->take(10)
            ->get();

        $chartLabels = [];
        $chartEntries = [];
        $chartExits = [];

        $chartData = StockMovement::where('created_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(created_at) as date, type, SUM(quantity) as total')
            ->groupBy('date', 'type')
            ->orderBy('date')
            ->get()
            ->groupBy('date');

        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartLabels[] = now()->subDays($i)->format('d/m');
            $chartEntries[] =
                optional($chartData->get($date)?->firstWhere('type', 'IN'))->total ?? 0;
            $chartExits[] =
                optional($chartData->get($date)?->firstWhere('type', 'OUT'))->total ?? 0;
        }

        $stockByCategory = Category::with('products')
            ->get()
            ->map(function ($category) {
                $category->stock_value = $category->products->sum(function ($product) {
                    return $product->quantity * $product->purchase_price;
                });
                return $category;
            })
            ->filter(fn ($category) => $category->stock_value > 0);

        return view('admin.dashboard.index', [
            'totalProducts'    => $totalProducts,
            'totalCategories'  => $totalCategories,
            'totalSuppliers'   => $totalSuppliers,
            'lowStockCount'    => $lowStockCount,
            'outOfStockCount'  => $outOfStockCount,
            'totalStockValue'  => $totalStockValue,
            'entriesThisMonth' => $entriesThisMonth,
            'exitsThisMonth'   => $exitsThisMonth,
            'lowStockProducts' => $lowStockProducts,
            'recentMovements'  => $recentMovements,
            'chartLabels'      => $chartLabels,
            'chartEntries'     => $chartEntries,
            'chartExits'       => $chartExits,
            'stockByCategory'  => $stockByCategory,
        ]);
    }
}