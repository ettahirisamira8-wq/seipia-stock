@extends('layouts.admin')
@section('title', 'Modifier entrée')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.stock-entries.index') }}">Entrées</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header"><i class="bi bi-pencil me-2 text-primary"></i>Modifier — {{ $stockEntry->reference }}</div>
            <div class="card-body">
                <form action="{{ route('admin.stock-entries.update', $stockEntry) }}" method="POST">
                    @csrf @method('PUT')
                    @include('admin.stock-entries._form')
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Mettre à jour</button>
                        <a href="{{ route('admin.stock-entries.index') }}" class="btn btn-light">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection