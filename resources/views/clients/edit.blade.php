@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>✏ Modifier Client</h2>

        <a href="{{ route('clients.index') }}" class="btn btn-secondary">
            ← Retour
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST" action="{{ route('clients.update', $client->id) }}">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Prénom</label>

                    <input type="text"
                           name="prenom"
                           class="form-control"
                           value="{{ $client->prenom }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nom</label>

                    <input type="text"
                           name="nom"
                           class="form-control"
                           value="{{ $client->nom }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Téléphone</label>

                    <input type="text"
                           name="telephone"
                           class="form-control"
                           value="{{ $client->telephone }}"
                           required>
                </div>

                <button type="submit" class="btn btn-primary">
                    💾 Modifier Client
                </button>

            </form>

        </div>
    </div>

</div>

@endsection