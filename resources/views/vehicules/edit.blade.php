@extends('layouts.app')

@section('main')
<div class="container py-5">
    <h2>Modifier Véhicule</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                   <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.vehicules.update', $vehicule->id_vehicule) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Marque</label>
            <input type="text" name="marque" class="form-control" value="{{ $vehicule->marque }}" required>
        </div>

        <div class="mb-3">
            <label>Modèle</label>
            <input type="text" name="modele" class="form-control" value="{{ $vehicule->modele }}" required>
        </div>

        <div class="mb-3">
            <label>Type</label>
            <input type="text" name="type" class="form-control" value="{{ $vehicule->type }}" required>
        </div>

        <div class="mb-3">
            <label>Prix Min</label>
            <input type="number" name="prix_min" class="form-control" value="{{ $vehicule->prix_min }}" required>
        </div>

        <div class="mb-3">
            <label>Prix Max</label>
            <input type="number" name="prix_max" class="form-control" value="{{ $vehicule->prix_max }}">
        </div>

        <div class="mb-3">
            <label>Image actuelle</label><br>
            @if($vehicule->image)
                <img src="{{ asset('storage/images/' . $vehicule->image) }}" alt="Image" width="150">
            @else
                N/A
            @endif
        </div>

        <div class="mb-3">
            <label>Changer Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Modifier</button>
        <a href="{{ route('admin.vehicules.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection