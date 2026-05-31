@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>🚗 Liste des véhicules</h3>
    <a href="{{ route('vehicules.create') }}" class="btn btn-primary">
        + Ajouter véhicule
    </a>
</div>

<table class="table table-bordered table-striped bg-white">
    <thead class="table-dark">
        <tr>
            <th>Image</th>
            <th>Marque</th>
            <th>Modèle</th>
            <th>Immatriculation</th>
            <th>Statut</th>
            <th>Prix Location</th>
            <th>Prix Vente</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($vehicules as $vehicule)
        <tr>

            <td>
                @if($vehicule->image)
                    <img src="{{ asset('storage/' . $vehicule->image) }}"
                         width="70"
                         style="border-radius:8px;">
                @else
                    <span class="text-muted">Pas d'image</span>
                @endif
            </td>

            <td>{{ $vehicule->marque }}</td>
            <td>{{ $vehicule->modele }}</td>
            <td>{{ $vehicule->immatriculation }}</td>

            <td>
                @if(strtolower($vehicule->statut) == 'disponible')
                    <span class="badge bg-success">
                        Disponible
                    </span>

                @elseif(strtolower($vehicule->statut) == 'loué')
                    <span class="badge bg-warning text-dark">
                        Loué
                    </span>

                @elseif(strtolower($vehicule->statut) == 'vendu')
                    <span class="badge bg-danger">
                        Vendu
                    </span>

                @else
                    <span class="badge bg-secondary">
                        {{ $vehicule->statut }}
                    </span>
                @endif
            </td>

            <td>{{ number_format($vehicule->prix_location, 0, ',', ' ') }} FCFA</td>
            <td>{{ number_format($vehicule->prix_vente, 0, ',', ' ') }} FCFA</td>

            <td class="d-flex gap-1">

                <a href="{{ route('vehicules.edit', $vehicule->id) }}"
                   class="btn btn-sm btn-warning">
                    Modifier
                </a>

                <form method="POST" action="{{ route('vehicules.destroy', $vehicule->id) }}">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-sm btn-danger"
                            onclick="return confirm('Supprimer ce véhicule ?')">
                        Supprimer
                    </button>
                </form>

            </td>

        </tr>
        @endforeach
    </tbody>
</table>

@endsection