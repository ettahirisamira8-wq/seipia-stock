@extends('layouts.admin')
@section('title', 'Sortie ' . $stockExit->reference)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.stock-exits.index') }}">Sorties</a></li>
    <li class="breadcrumb-item active">{{ $stockExit->reference }}</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-arrow-up-circle me-2 text-danger"></i>Sortie de stock</span>
                <span class="badge bg-danger font-monospace">{{ $stockExit->reference }}</span>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">Produit</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $stockExit->product->name ?? '—' }}</dd>
                    <dt class="col-sm-4 text-muted">Raison</dt>
                    <dd class="col-sm-8"><span class="badge bg-light text-dark">{{ $stockExit->reason_label }}</span></dd>
                    <dt class="col-sm-4 text-muted">Quantité</dt>
                    <dd class="col-sm-8">{{ $stockExit->quantity }}</dd>
                    <dt class="col-sm-4 text-muted">Prix unitaire</dt>
                    <dd class="col-sm-8">{{ number_format($stockExit->unit_price,2) }} MAD</dd>
                    <dt class="col-sm-4 text-muted">Total</dt>
                    <dd class="col-sm-8 fw-bold text-danger fs-5">{{ number_format($stockExit->total_price,2) }} MAD</dd>
                    <dt class="col-sm-4 text-muted">Date</dt>
                    <dd class="col-sm-8">{{ $stockExit->exit_date->format('d/m/Y') }}</dd>
                    <dt class="col-sm-4 text-muted">Enregistré par</dt>
                    <dd class="col-sm-8">{{ $stockExit->user->name ?? '—' }}</dd>
                    @if($stockExit->notes)
                    <dt class="col-sm-4 text-muted">Notes</dt>
                    <dd class="col-sm-8">{{ $stockExit->notes }}</dd>
                    @endif
                </dl>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <a href="{{ route('admin.stock-exits.edit', $stockExit) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-pencil me-1"></i>Modifier
                </a>
                <a href="{{ route('admin.stock-exits.index') }}" class="btn btn-sm btn-light">Retour</a>
            </div>
        </div>
    </div>
</div>
@endsection