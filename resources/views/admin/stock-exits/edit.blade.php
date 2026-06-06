@extends('layouts.admin')
@section('title', 'Modifier sortie')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.stock-exits.index') }}">Sorties</a></li>
    <li class="breadcrumb-item active">Modifier</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header"><i class="bi bi-pencil me-2 text-primary"></i>Modifier — {{ $stockExit->reference }}</div>
            <div class="card-body">
                <form action="{{ route('admin.stock-exits.update', $stockExit) }}" method="POST">
                    @csrf @method('PUT')
                    @include('admin.stock-exits._form')
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Mettre à jour</button>
                        <a href="{{ route('admin.stock-exits.index') }}" class="btn btn-light">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection