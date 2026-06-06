@extends('layouts.admin')
@section('title', 'Entrée ' . $stockEntry->reference)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.stock-entries.index') }}">Entrées</a></li>
    <li class="breadcrumb-item active">{{ $stockEntry->reference }}</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-arrow-down-circle me-2 text-success"></i>Entrée de stock</span>
                <span class="badge bg-success font-monospace">{{ $stockEntry->reference }}</span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Produit</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $stockEntry->product->name ?? '—' }}</dd>
                    <dt class="col-sm-4 text-muted">Fournisseur</dt>
                    <dd class="col-sm-8">{{ $stockEntry->supplier->name ?? '—' }}</dd>
                    <dt class="col-sm-4 text-muted">Quantité</dt>
                    <dd class="col-sm-8">{{ $stockEntry->quantity }}</dd>
                    <dt class="col-sm-4 text-muted">Prix unitaire</dt>
                    <dd class="col-sm-8">{{ number_format($stockEntry->unit_price,2) }} MAD</dd>
                    <dt class="col-sm-4 text-muted">Total</dt>
                    <dd class="col-sm-8 fw-bold text-success fs-5">{{ number_format($stockEntry->total_price,2) }} MAD</dd>
                    <dt class="col-sm-4 text-muted">Date</dt>
                    <dd class="col-sm-8">{{ $stockEntry->entry_date->format('d/m/Y') }}</dd>
                    <dt class="col-sm-4 text-muted">Enregistré par</dt>
                    <dd class="col-sm-8">{{ $stockEntry->user->name ?? '—' }}</dd>
                    @if($stockEntry->notes)
                    <dt class="col-sm-4 text-muted">Notes</dt>
                    <dd class="col-sm-8">{{ $stockEntry->notes }}</dd>
                    @endif
                </dl>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <a href="{{ route('admin.stock-entries.edit', $stockEntry) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-pencil me-1"></i>Modifier
                </a>
                <a href="{{ route('admin.stock-entries.index') }}" class="btn btn-sm btn-light">Retour</a>
            </div>
        </div>
    </div>
</div>
@endsection