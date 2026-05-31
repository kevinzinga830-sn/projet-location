@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Liste des clients</h2>

    <a href="{{ route('clients.create') }}" class="btn btn-primary">
        + Ajouter client
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Prénom</th>
            <th>Nom</th>
            <th>Téléphone</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($clients as $client)
        <tr>
            <td>{{ $client->prenom }}</td>
            <td>{{ $client->nom }}</td>
            <td>{{ $client->telephone }}</td>

            <td>
                <a href="{{ route('clients.edit', $client->id) }}" class="btn btn-warning btn-sm">
                    Modifier
                </a>

                <form action="{{ route('clients.destroy', $client->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce client ?')">
                        Supprimer
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection