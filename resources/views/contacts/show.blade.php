@extends('layouts.app')

@section('content')
<h1 class="mb-4">Détails du contact</h1>

<ul class="list-group">
    <li class="list-group-item"><strong>Nom :</strong> {{ $contact->name }}</li>
    <li class="list-group-item"><strong>Email :</strong> {{ $contact->email ?? '-' }}</li>
    <li class="list-group-item"><strong>Téléphone :</strong> {{ $contact->phone ?? '-' }}</li>
    <li class="list-group-item"><strong>Catégorie :</strong> {{ ucfirst($contact->category) }}</li>
</ul>

<a href="{{ route('contacts.index') }}" class="btn btn-secondary mt-3">Retour</a>
@endsection
