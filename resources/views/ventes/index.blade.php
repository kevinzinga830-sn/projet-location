@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0 text-dark">Gestion des Ventes</h2>

        <a href="{{ route('ventes.create') }}" class="btn btn-dark shadow-sm px-4">
            <i class="fas fa-plus me-2"></i> Enregistrer une vente
        </a>
    </div>

    <div class="card shadow-sm border-0" style="border-radius: 12px;">
        <div class="card-body p-0">

            <table class="table table-hover mb-0">

                <thead class="bg-light text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                    <tr>
                        <th class="px-4 py-3 text-secondary">Véhicule</th>
                        <th class="py-3 text-secondary">Client</th>
                        <th class="py-3 text-secondary">Montant</th>
                        <th class="py-3 text-secondary">Date</th>
                        <th class="py-3 text-secondary text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($ventes as $vente)

                    <tr class="align-middle">

                        {{-- VEHICULE --}}
                        <td class="px-4">
                            <span class="fw-bold text-dark">
                                {{ $vente->marque_vehicule }}
                            </span>
                            <br>
                            <small class="text-muted">
                                {{ $vente->modele_vehicule }}
                            </small>
                        </td>

                        {{-- CLIENT --}}
                        <td>
                            {{ $vente->nom_client }}
                        </td>

                        {{-- MONTANT --}}
                        <td class="fw-bold text-success">
                            {{ number_format($vente->prix_vente, 0, ',', ' ') }} XOF
                        </td>

                        {{-- DATE --}}
                        <td>
                            {{ \Carbon\Carbon::parse($vente->date_heure_vente)->format('d/m/Y') }}
                        </td>

                        {{-- ACTIONS --}}
                        <td class="text-center">

                            {{-- PRINT --}}
                            <button onclick="window.print()" class="btn btn-sm btn-outline-dark">
                                <i class="fas fa-print"></i>
                            </button>

                            {{-- PDF FACTURE --}}
                            <a href="{{ route('facture.vente', $vente->id) }}"
                               class="btn btn-sm btn-primary">

                                PDF
                            </a>

                            {{-- EDIT --}}
                            <a href="{{ route('ventes.edit', $vente->id) }}"
                               class="btn btn-sm btn-outline-primary">

                                <i class="fas fa-edit"></i>
                            </a>

                            {{-- DELETE --}}
                            <form action="{{ route('ventes.destroy', $vente->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Êtes-vous sûr ?')">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            Aucune vente enregistrée. Cliquez sur "Enregistrer une vente".
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection