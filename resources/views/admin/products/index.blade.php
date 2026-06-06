@extends('layouts.admin')
@section('title', 'Produits')
@section('breadcrumb')
    <li class="breadcrumb-item active">Produits</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-box-seam me-2 text-primary"></i>Produits</h5>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nouveau produit
    </a>
</div>
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Nom, SKU, code-barres..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Toutes catégories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id')==$cat->id?'selected':'' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="supplier_id" class="form-select form-select-sm">
                    <option value="">Tous fournisseurs</option>
                    @foreach($suppliers as $sup)
                        <option value="{{ $sup->id }}" {{ request('supplier_id')==$sup->id?'selected':'' }}>
                            {{ $sup->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Tous stocks</option>
                    <option value="low" {{ request('status')==='low'?'selected':'' }}>Stock bas</option>
                    <option value="out" {{ request('status')==='out'?'selected':'' }}>Rupture</option>
                    <option value="active" {{ request('status')==='active'?'selected':'' }}>Actif</option>
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-light">Reset</a>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Produit</th>
                    <th>Catégorie</th>
                    <th>Fournisseur</th>
                    <th class="text-center">Stock</th>
                    <th class="text-end">Prix achat</th>
                    <th class="text-end">Prix vente</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($product->image)
                                <img src="{{ $product->image_url }}" alt=""
                                     style="width:36px;height:36px;object-fit:cover;border-radius:6px">
                            @else
                                <div class="d-flex align-items-center justify-content-center bg-light rounded"
                                     style="width:36px;height:36px;flex-shrink:0">
                                    <i class="bi bi-box text-muted"></i>
                                </div>
                            @endif
                            <div>
                                <div class="fw-semibold">{{ $product->name }}</div>
                                <small class="text-muted font-monospace">{{ $product->sku }}</small>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge bg-light text-dark">{{ $product->category->name ?? '—' }}</span></td>
                    <td class="text-muted small">{{ $product->supplier->name ?? '—' }}</td>
                    <td class="text-center">
                        <span class="badge badge-stock-{{ $product->stock_status }}">
                            {{ $product->quantity }} {{ $product->unit }}
                        </span>
                    </td>
                    <td class="text-end small">{{ number_format($product->purchase_price,2) }} MAD</td>
                    <td class="text-end small">{{ number_format($product->selling_price,2) }} MAD</td>
                    <td class="text-end">
                        <a href="{{ route('admin.products.show', $product) }}"
                           class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.products.edit', $product) }}"
                           class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.products.destroy', $product) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer ce produit ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Aucun produit trouvé</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div class="card-footer bg-white">{{ $products->links() }}</div>
    @endif
</div>
@endsection