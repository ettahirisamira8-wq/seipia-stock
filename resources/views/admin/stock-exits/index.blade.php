@extends('layouts.admin')
@section('title', 'Sorties de stock')
@section('breadcrumb')
    <li class="breadcrumb-item active">Sorties de stock</li>
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-arrow-up-circle me-2 text-danger"></i>Sorties de stock</h5>
    <a href="{{ route('admin.stock-exits.create') }}" class="btn btn-danger btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nouvelle sortie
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
            <div class="col-md-2">
                <select name="reason" class="form-select form-select-sm">
                    <option value="">Toutes raisons</option>
                    @foreach($reasons as $key => $label)
                        <option value="{{ $key }}" {{ request('reason')===$key?'selected':'' }}>{{ $label }}</option>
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
                <a href="{{ route('admin.stock-exits.index') }}" class="btn btn-sm btn-light">Reset</a>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>{{ $exits->total() }} sortie(s)</span>
        <span class="fw-bold text-danger">Total: {{ number_format($totalValue, 2) }} MAD</span>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Référence</th>
                    <th>Produit</th>
                    <th>Raison</th>
                    <th class="text-center">Qté</th>
                    <th class="text-end">P.U.</th>
                    <th class="text-end">Total</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($exits as $exit)
                <tr>
                    <td class="font-monospace small text-danger">{{ $exit->reference }}</td>
                    <td class="fw-semibold">{{ $exit->product->name ?? '—' }}</td>
                    <td><span class="badge bg-light text-dark">{{ $exit->reason_label }}</span></td>
                    <td class="text-center">{{ $exit->quantity }}</td>
                    <td class="text-end small">{{ number_format($exit->unit_price,2) }} MAD</td>
                    <td class="text-end fw-semibold">{{ number_format($exit->total_price,2) }} MAD</td>
                    <td class="text-muted small">{{ $exit->exit_date->format('d/m/Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.stock-exits.show', $exit) }}"
                           class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.stock-exits.edit', $exit) }}"
                           class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.stock-exits.destroy', $exit) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Annuler cette sortie ? Le stock sera restauré.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Aucune sortie trouvée</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($exits->hasPages())
    <div class="card-footer bg-white">{{ $exits->links() }}</div>
    @endif
</div>
@endsection