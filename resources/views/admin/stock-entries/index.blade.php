@extends('layouts.admin')
@section('title', 'Entrées de stock')
@section('breadcrumb')
    <li class="breadcrumb-item active">Entrées de stock</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-arrow-down-circle me-2 text-success"></i>Entrées de stock</h5>
    <a href="{{ route('admin.stock-entries.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nouvelle entrée
    </a>
</div>
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <select name="product_id" class="form-select form-select-sm">
                    <option value="">Tous les produits</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" {{ request('product_id')==$p->id?'selected':'' }}>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="supplier_id" class="form-select form-select-sm">
                    <option value="">Tous fournisseurs</option>
                    @foreach($suppliers as $s)
                        <option value="{{ $s->id }}" {{ request('supplier_id')==$s->id?'selected':'' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
                <a href="{{ route('admin.stock-entries.index') }}" class="btn btn-sm btn-light">Reset</a>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>{{ $entries->total() }} entrée(s)</span>
        <span class="fw-bold text-success">Total: {{ number_format($totalValue, 2) }} MAD</span>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Référence</th>
                    <th>Produit</th>
                    <th>Fournisseur</th>
                    <th class="text-center">Qté</th>
                    <th class="text-end">P.U.</th>
                    <th class="text-end">Total</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($entries as $entry)
                <tr>
                    <td class="font-monospace small text-primary">{{ $entry->reference }}</td>
                    <td class="fw-semibold">{{ $entry->product->name ?? '—' }}</td>
                    <td class="text-muted small">{{ $entry->supplier->name ?? '—' }}</td>
                    <td class="text-center">{{ $entry->quantity }}</td>
                    <td class="text-end small">{{ number_format($entry->unit_price,2) }} MAD</td>
                    <td class="text-end fw-semibold">{{ number_format($entry->total_price,2) }} MAD</td>
                    <td class="text-muted small">{{ $entry->entry_date->format('d/m/Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.stock-entries.show', $entry) }}"
                           class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.stock-entries.edit', $entry) }}"
                           class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.stock-entries.destroy', $entry) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Annuler cette entrée ? Le stock sera ajusté.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Aucune entrée trouvée</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($entries->hasPages())
    <div class="card-footer bg-white">{{ $entries->links() }}</div>
    @endif
</div>
@endsection