@extends('layouts.app')

@section('content')
<h1 class="mb-4">Modifier le contact</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('contacts.update', $contact->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="name" class="form-control" value="{{ $contact->name }}" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $contact->email }}">
    </div>
    <div class="mb-3">
        <label>Téléphone</label>
        <input type="text" name="phone" class="form-control" value="{{ $contact->phone }}">
    </div>
    <div class="mb-3">
        <label>Catégorie</label>
        <select name="category" class="form-select">
            <option {{ $contact->category == 'ami' ? 'selected' : '' }}>ami</option>
            <option {{ $contact->category == 'famille' ? 'selected' : '' }}>famille</option>
            <option {{ $contact->category == 'travail' ? 'selected' : '' }}>travail</option>
            <option {{ $contact->category == 'autre' ? 'selected' : '' }}>autre</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Modifier</button>
    <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
