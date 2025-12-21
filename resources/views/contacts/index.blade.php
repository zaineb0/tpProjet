@extends('layouts.app')

@section('content')
<h1 class="mb-4">Liste des contacts</h1>

<a href="{{ route('contacts.create') }}" class="btn btn-primary mb-3">Ajouter un contact</a>

<table class="table table-hover table-bordered align-middle">
    <thead class="table-dark text-center">
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Catégorie</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($contacts as $contact)
            <tr>
                <td>{{ $contact->name }}</td>
                <td>{{ $contact->email ?? '-' }}</td>
                <td>{{ $contact->phone ?? '-' }}</td>
                <td>{{ ucfirst($contact->category) }}</td>
                <td class="text-center">
                    <a href="{{ route('contacts.show', $contact->id) }}" class="btn btn-info btn-sm">Voir</a>
                    <a href="{{ route('contacts.edit', $contact->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                    <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer ce contact ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">Aucun contact trouvé.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="d-flex justify-content-center mt-4">
    {{ $contacts->links() }}
</div>
@endsection
