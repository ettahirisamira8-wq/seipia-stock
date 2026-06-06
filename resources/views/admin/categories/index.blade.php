@extends('layouts.admin')
@section('title', 'Catégories')

@section('breadcrumb')
    <li class="breadcrumb-item active">Catégories</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-tags me-2 text-primary"></i>Catégories</h5>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nouvelle catégorie
    </a>
</div>

{{-- Filtres --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Rechercher..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Tous les statuts</option>
                    <option value="1" {{ request('status')==='1'?'selected':'' }}>Actif</option>
                    <option value="0" {{ request('status')==='0'?'selected':'' }}>Inactif</option>
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-light">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Couleur</th>
                    <th class="text-center">Produits</th>
                    <th class="text-center">Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                <tr>
                    <td class="text-muted small">{{ $cat->id }}</td>
                    <td>
                        <span class="fw-semibold">{{ $cat->name }}</span>
                        @if($cat->description)
                            <br><small class="text-muted">{{ Str::limit($cat->description, 50) }}</small>
                        @endif
                    </td>
                    <td>
                        <span class="d-inline-block rounded-circle border"
                              style="width:22px;height:22px;background:{{ $cat->color ?? '#6c757d' }}"></span>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-light text-dark">{{ $cat->products_count }}</span>
                    </td>
                    <td class="text-center">
                        @if($cat->active)
                            <span class="badge bg-success-subtle text-success">Actif</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary">Inactif</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.categories.show', $cat) }}"
                           class="btn btn-sm btn-light" title="Voir"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.categories.edit', $cat) }}"
                           class="btn btn-sm btn-light" title="Modifier"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.categories.destroy', $cat) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer cette catégorie ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger" title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Aucune catégorie trouvée</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())
    <div class="card-footer bg-white">{{ $categories->links() }}</div>
    @endif
</div>
@endsection