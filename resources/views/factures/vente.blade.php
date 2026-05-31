<!DOCTYPE html>
<html>
<head>
    <title>Facture Vente - RAY-SERVICES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<div class="text-center mb-4">
    <h2>RAY-SERVICES</h2>
    <p>LOCATION & VENTE DE VÉHICULE</p>
</div>

<hr>

<h4>FACTURE DE VENTE</h4>

<table class="table table-bordered mt-3">
    <tr>
        <th>Client</th>
        <td>{{ $vente->nom_client }}</td>
    </tr>

    <tr>
        <th>Véhicule</th>
        <td>{{ $vente->marque_vehicule }} {{ $vente->modele_vehicule }}</td>
    </tr>

    <tr>
        <th>Prix de vente</th>
        <td>{{ number_format($vente->prix_vente, 0, ',', ' ') }} XOF</td>
    </tr>

    <tr>
        <th>Date</th>
        <td>{{ $vente->date_heure_vente }}</td>
    </tr>

    <tr>
        <th>Vendeur</th>
        <td>{{ $vente->vendeur_prenom }} {{ $vente->vendeur_nom }}</td>
    </tr>
</table>

<div class="text-end mt-4">
    <button onclick="window.print()" class="btn btn-dark">
        Imprimer la facture
    </button>
</div>

</body>
</html>