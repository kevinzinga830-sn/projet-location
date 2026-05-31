@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">
            🚗 Gestion des Locations
        </h2>

        <a href="{{ route('locations.create') }}" class="btn btn-success">
            ➕ Enregistrer une Location
        </a>

    </div>

    <div class="card shadow border-0">

        <div class="card-body">

            <table class="table table-bordered table-striped align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>Facture</th>
                        <th>Client</th>
                        <th>Véhicule</th>
                        <th>Date/Heure Aller</th>
                        <th>Date/Heure Retour</th>
                        <th>Jours</th>
                        <th>Prix/Jour</th>
                        <th>Total</th>
                        <th>Statut</th>
                        <th width="250">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($locations as $location)
                    <tr>
                        <td>{{ $location->groupe_id }}</td>
                        <td>
                            {{ $location->client->nom ?? 'N/A' }}
                            {{ $location->client->prenom ?? '' }}
                        </td>
                        <td>
                            {{ $location->vehicule->marque ?? 'N/A' }}
                            {{ $location->vehicule->modele ?? '' }}
                        </td>
                        <td>
                            {{ $location->date_aller }} 
                            <span class="fw-bold">{{ substr($location->heure_aller, 0, 5) }}</span>
                        </td>
                        <td>
                            {{ $location->date_retour }} 
                            <span class="fw-bold">{{ substr($location->heure_retour, 0, 5) }}</span>
                        </td>
                        <td>{{ $location->jours }} jour(s)</td>
                        <td>{{ number_format($location->montant_un, 0, ',', ' ') }} FCFA</td>
                        <td class="fw-bold text-success">
                            {{ number_format($location->montant_total, 0, ',', ' ') }} FCFA
                        </td>
                        <td>
                            @if($location->statut == 'Disponible')
                                <span class="badge bg-success">Disponible</span>
                            @elseif($location->statut == 'Loué')
                                <span class="badge bg-danger">Loué</span>
                            @else
                                <span class="badge bg-secondary">{{ $location->statut }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('locations.edit', $location->id) }}" class="btn btn-primary btn-sm">Modifier</a>
                            
                            <a href="{{ route('locations.facture', $location->id) }}" class="btn btn-info btn-sm" target="_blank">📄 Facture</a>

                            <form action="{{ route('locations.destroy', $location->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette location ?')">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center text-muted">Aucune location enregistrée.</td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection