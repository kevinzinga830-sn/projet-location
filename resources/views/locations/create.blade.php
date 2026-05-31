@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow border-0 p-4">
        <h3 class="fw-bold mb-4">➕ Nouvelle Location Multiple</h3>
        
        <form action="{{ route('locations.store') }}" method="POST" id="locationForm">
            @csrf
            <div class="mb-4">
                <label class="fw-bold">Client</label>
                <select name="client_id" class="form-select" required>
                    <option value="">Sélectionnez un client</option>
                    @foreach($clients as $c) 
                        <option value="{{ $c->id }}">{{ $c->nom }} {{ $c->prenom ?? '' }}</option> 
                    @endforeach
                </select>
            </div>

            <table class="table table-bordered" id="vehiculesTable">
                <thead class="table-light">
                    <tr>
                        <th>Véhicule</th>
                        <th>Prix/Jour (FCFA)</th>
                        <th>Aller (Date/Heure)</th>
                        <th>Retour (Date/Heure)</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="rowsContainer">
                    </tbody>
            </table>

            <div class="mt-3">
                <button type="button" class="btn btn-secondary" onclick="addRow()">+ Ajouter un véhicule</button>
                <button type="submit" class="btn btn-success px-4">💾 Enregistrer la location</button>
            </div>
        </form>
    </div>
</div>

<script>
function addRow() {
    let row = `<tr>
        <td>
            <select name="vehicule_id[]" class="form-select" required>
                @foreach($vehicules as $v)
                    <option value="{{$v->id}}">{{$v->marque}} - {{$v->modele}}</option>
                @endforeach
            </select>
        </td>
        <td><input type="number" name="prix[]" class="form-control" placeholder="Prix" required></td>
        <td><input type="datetime-local" name="aller[]" class="form-control" required></td>
        <td><input type="datetime-local" name="retour[]" class="form-control" required></td>
        <td class="text-center">
            <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()">X</button>
        </td>
    </tr>`;
    document.getElementById('rowsContainer').insertAdjacentHTML('beforeend', row);
}

// Ajouter une ligne par défaut au chargement
window.onload = addRow;
</script>
@endsection