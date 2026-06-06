@extends('layouts.admin')
@section('title', $product->name)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Produits</a></li>
    <li class="breadcrumb-item active">{{ $product->name }}</li>
@endsection
@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center py-4">
                @if($product->image)
                    <img src="{{ $product->image_url }}" alt="" class="rounded mb-3"
                         style="width:120px;height:120px;object-fit:cover">
                @else
                    <div class="mx-auto mb-3 rounded d-flex align-items-center justify-content-center bg-light"
                         style="width:100px;height:100px">
                        <i class="bi bi-box text-muted fs-1"></i>
                    </div>
                @endif
                <h5 class="fw-bold mb-1">{{ $product->name }}</h5>
                <p class="font-monospace text-muted small mb-2">{{ $product->sku }}</p>
                <span class="badge badge-stock-{{ $product->stock_status }} fs-6 mb-3">
                    {{ $product->quantity }} {{ $product->unit }}
                </span>
                <hr>
                <div class="row text-center g-2">
                    <div class="col-6">
                        <div class="small text-muted">Prix achat</div>
                        <div class="fw-bold">{{ number_format($product->purchase_price,2) }} MAD</div>
                    </div>
                    <div class="col-6">
                        <div class="small text-muted">Prix vente</div>
                        <div class="fw-bold text-success">{{ number_format($product->selling_price,2) }} MAD</div>
                    </div>
                    <div class="col-6">
                        <div class="small text-muted">Marge</div>
                        <div class="fw-bold">{{ $product->profit_margin }}%</div>
                    </div>
                    <div class="col-6">
                        <div class="small text-muted">Valeur stock</div>
                        <div class="fw-bold">{{ number_format($product->stock_value,2) }} MAD</div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white d-flex gap-2 justify-content-center">
                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-pencil me-1"></i>Modifier
                </a>
                <a href="{{ route('admin.stock-entries.create') }}?product_id={{ $product->id }}"
                   class="btn btn-sm btn-success"><i class="bi bi-arrow-down-circle me-1"></i>Entrée</a>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-clock-history me-2"></i>Mouvements de stock</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Type</th><th class="text-center">Qté</th><th class="text-center">Avant</th><th class="text-center">Après</th><th>Ref</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        @forelse($movements as $mv)
                        <tr>
                            <td><span class="badge bg-{{ $mv->type_badge_class }}">{{ $mv->type_label }}</span></td>
                            <td class="text-center fw-semibold">{{ $mv->quantity }}</td>
                            <td class="text-center text-muted">{{ $mv->quantity_before }}</td>
                            <td class="text-center">{{ $mv->quantity_after }}</td>
                            <td class="font-monospace small">{{ $mv->reference }}</td>
                            <td class="text-muted small">{{ $mv->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">Aucun mouvement</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($movements->hasPages())
            <div class="card-footer bg-white">{{ $movements->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection 