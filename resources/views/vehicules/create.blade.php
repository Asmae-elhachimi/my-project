@extends('layouts.app')

@section('main')
<div class="container py-5">
    <h2>Ajouter un Véhicule</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                   <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.vehicules.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Marque</label>
            <input type="text" name="marque" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Modèle</label>
            <input type="text" name="modele" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Type</label>
            <input type="text" name="type" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Prix Min</label>
            <input type="number" name="prix_min" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Prix Max</label>
            <input type="number" name="prix_max" class="form-control">
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Ajouter</button>
    </form>
</div>
@endsection