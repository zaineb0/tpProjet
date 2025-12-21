@extends('layouts.app')

@section('content')
<h1 class="mb-4">Ajouter un contact</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('contacts.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>
    <div class="mb-3">
        <label>Téléphone</label>
        <input type="text" name="phone" class="form-control">
    </div>
    <div class="mb-3">
        <label>Catégorie</label>
        <select name="category" class="form-select">
            <option value="ami">Ami</option>
            <option value="famille">Famille</option>
            <option value="travail">Travail</option>
            <option value="autre" selected>Autre</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Enregistrer</button>
    <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
