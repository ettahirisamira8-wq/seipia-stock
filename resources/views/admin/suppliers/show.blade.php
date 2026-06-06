@extends('layouts.admin')
@section('title', $supplier->name)
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.suppliers.index') }}">Fournisseurs</a></li>
    <li class="breadcrumb-item active">{{ $supplier->name }}</li>
@endsection
@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center py-4">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                     style="width:70px;height:70px;background:linear-gradient(135deg,#1a3c5e,#2563a8)">
                    <span class="text-white fw-bold fs-4">{{ $supplier->initials }}</span>
                </div>
                <h5 class="fw-bold mb-1">{{ $supplier->name }}</h5>
                @if($supplier->ice)
                    <p class="text-muted small mb-1">ICE: {{ $supplier->ice }}</p>
                @endif
                <span class="badge {{ $supplier->active ? 'bg-success' : 'bg-secondary' }} mb-3">
                    {{ $supplier->active ? 'Actif' : 'Inactif' }}
                </span>
                <hr>
                <ul class="list-unstyled text-start small">
                    @if($supplier->email)
                    <li class="mb-1"><i class="bi bi-envelope me-2 text-muted"></i>{{ $supplier->email }}</li>
                    @endif
                    @if($supplier->phone)
                    <li class="mb-1"><i class="bi bi-telephone me-2 text-muted"></i>{{ $supplier->phone }}</li>
                    @endif
                    @if($supplier->city)
                    <li class="mb-1"><i class="bi bi-geo-alt me-2 text-muted"></i>{{ $supplier->city }}</li>
                    @endif
                    @if($supplier->contact_person)
                    <li class="mb-1"><i class="bi bi-person me-2 text-muted"></i>{{ $supplier->contact_person }}</li>
                    @endif
                </ul>
            </div>
            <div class="card-footer bg-white d-flex gap-2 justify-content-center">
                <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-pencil me-1"></i>Modifier
                </a>
                <a href="{{ route('admin.suppliers.index') }}" class="btn btn-sm btn-light">Retour</a>
            </div>
        </div>
        <div class="card mt-3">
            <div class="card-body text-center">
                <div class="fw-bold fs-5 text-primary">{{ number_format($totalValue, 2) }} MAD</div>
                <small class="text-muted">Total achats</small>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-arrow-down-circle me-2"></i>Historique entrées</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Référence</th><th>Produit</th><th class="text-center">Qté</th><th class="text-end">Total</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        @forelse($entries as $entry)
                        <tr>
                            <td class="font-monospace small">{{ $entry->reference }}</td>
                            <td>{{ $entry->product->name ?? '—' }}</td>
                            <td class="text-center">{{ $entry->quantity }}</td>
                            <td class="text-end">{{ number_format($entry->total_price,2) }} MAD</td>
                            <td class="text-muted small">{{ $entry->entry_date->format('d/m/Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">Aucune entrée</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($entries->hasPages())
            <div class="card-footer bg-white">{{ $entries->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection