@extends('layouts.admin')
@section('title', $category->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Catégories</a></li>
    <li class="breadcrumb-item active">{{ $category->name }}</li>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center py-4">
                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                     style="width:70px;height:70px;background:{{ $category->color ?? '#1a3c5e' }}">
                    <i class="bi bi-{{ $category->icon ?? 'tag' }} text-white fs-3"></i>
                </div>
                <h5 class="fw-bold mb-1">{{ $category->name }}</h5>
                <p class="text-muted small mb-3">{{ $category->description ?? 'Aucune description' }}</p>
                <span class="badge {{ $category->active ? 'bg-success' : 'bg-secondary' }}">
                    {{ $category->active ? 'Actif' : 'Inactif' }}
                </span>
            </div>
            <div class="card-footer bg-white d-flex gap-2 justify-content-center">
                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-pencil me-1"></i>Modifier
                </a>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-light">Retour</a>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="bi bi-box-seam me-2"></i>Produits ({{ $category->products->count() }})</span>
                <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-plus-lg"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produit</th>
                            <th class="text-center">Stock</th>
                            <th class="text-end">Prix vente</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($category->products as $product)
                        <tr>
                            <td>
                                <a href="{{ route('admin.products.show', $product) }}"
                                   class="text-decoration-none fw-semibold">{{ $product->name }}</a>
                                <br><small class="text-muted font-monospace">{{ $product->sku }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-stock-{{ $product->stock_status }}">
                                    {{ $product->quantity }} {{ $product->unit }}
                                </span>
                            </td>
                            <td class="text-end">{{ number_format($product->selling_price,2) }} MAD</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">Aucun produit</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection