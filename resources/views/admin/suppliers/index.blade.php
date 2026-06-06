@extends('layouts.admin')
@section('title', 'Fournisseurs')

@section('breadcrumb')
    <li class="breadcrumb-item active">Fournisseurs</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-truck me-2 text-primary"></i>Fournisseurs</h5>
    <a href="{{ route('admin.suppliers.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nouveau fournisseur
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Nom, email, ville, ICE..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Tous</option>
                    <option value="1" {{ request('status')==='1'?'selected':'' }}>Actif</option>
                    <option value="0" {{ request('status')==='0'?'selected':'' }}>Inactif</option>
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
                <a href="{{ route('admin.suppliers.index') }}" class="btn btn-sm btn-light">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Fournisseur</th>
                    <th>Contact</th>
                    <th>Ville</th>
                    <th class="text-center">Entrées</th>
                    <th class="text-center">Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $supplier)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="user-avatar" style="width:34px;height:34px;font-size:0.75rem;
                                 background:linear-gradient(135deg,#1a3c5e,#2563a8);border-radius:50%;
                                 display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;flex-shrink:0">
                                {{ $supplier->initials }}
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $supplier->name }}</div>
                                <small class="text-muted">{{ $supplier->ice ?? '' }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div>{{ $supplier->email ?? '—' }}</div>
                        <small class="text-muted">{{ $supplier->phone ?? '' }}</small>
                    </td>
                    <td>{{ $supplier->city ?? '—' }}</td>
                    <td class="text-center">
                        <span class="badge bg-light text-dark">{{ $supplier->stock_entries_count }}</span>
                    </td>
                    <td class="text-center">
                        @if($supplier->active)
                            <span class="badge bg-success-subtle text-success">Actif</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary">Inactif</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.suppliers.show', $supplier) }}"
                           class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.suppliers.edit', $supplier) }}"
                           class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.suppliers.destroy', $supplier) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer ce fournisseur ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Aucun fournisseur trouvé</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($suppliers->hasPages())
    <div class="card-footer bg-white">{{ $suppliers->links() }}</div>
    @endif
</div>
@endsection