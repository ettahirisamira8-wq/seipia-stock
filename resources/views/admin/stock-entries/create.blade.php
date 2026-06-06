@extends('layouts.admin')
@section('title', 'Nouvelle entrée de stock')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.stock-entries.index') }}">Entrées</a></li>
    <li class="breadcrumb-item active">Nouvelle</li>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header"><i class="bi bi-arrow-down-circle me-2 text-success"></i>Nouvelle entrée de stock</div>
            <div class="card-body">
                <form action="{{ route('admin.stock-entries.store') }}" method="POST">
                    @csrf
                    @include('admin.stock-entries._form')
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Enregistrer</button>
                        <a href="{{ route('admin.stock-entries.index') }}" class="btn btn-light">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection