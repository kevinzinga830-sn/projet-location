<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture LEVY-SERVICES</title>
    <style>
        @page { size: A4; margin: 15px; }
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.3; font-size: 14px; }
        .invoice-box { max-width: 800px; margin: auto; padding: 20px; border: 1px solid #eee; }
        .header-bg { background-color: #3498db; height: 8px; width: 100%; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background-color: #3498db; color: white; padding: 8px; text-align: left; }
        td { padding: 8px; border: 1px solid #ddd; }
        .col-paiement { display: flex; flex-direction: column; gap: 5px; margin-top: 5px; border: 1px solid #ddd; padding: 10px; border-radius: 5px; width: 220px; }
        .checkbox-item { cursor: pointer; display: flex; align-items: center; gap: 8px; }
        input { border: none; border-bottom: 1px dashed #999; font-family: inherit; width: 150px; }
        @media print { .no-print { display: none; } input { border: none; } }
    </style>
</head>
<body>

<div class="invoice-box">
    <div style="display: flex; justify-content: space-between; align-items: start;">
        <img src="{{ asset('logo.png') }}" alt="Logo LEVY-SERVICES" style="width: 180px; height: auto;">
        <div style="text-align: right;">
            <h1 style="text-transform: uppercase; margin: 0; font-size: 24px;">FACTURE</h1>
            <div style="font-size: 20px; font-weight: bold;">LEVY-SERVICES</div>
        </div>
    </div>

    <div class="header-bg" style="margin-top: 10px;"></div>

    <div style="font-size: 12px; margin-bottom: 15px;">
        <strong>Adresse :</strong> Centre-Ville, Pointe-Noire, RC | <strong>Tél :</strong> +242 05 050 92 92
    </div>

    <div style="display: flex; justify-content: space-between; border-top: 2px solid #3498db; padding-top: 10px; font-size: 13px;">
        <div>
            <strong>Client :</strong> {{ $locations->first()->client->nom }} {{ $locations->first()->client->prenom }}<br>
            <strong>Tél :</strong> {{ $locations->first()->client->telephone ?? '' }}<br>
            <strong>Adresse :</strong> <input type="text" placeholder="...">
        </div>
        <div style="background: #f9f9f9; padding: 10px; border-radius: 5px;">
            <strong>Statistiques Client :</strong><br>
            Véhicules loués : <strong>{{ $totalVehiculesLoues }}</strong><br>
            Montant total dépensé : <strong>{{ number_format($montantTotalCumule, 0, ',', ' ') }} FCFA</strong>
        </div>
        <div>
    <strong>N° Facture :</strong> {{ $locations->first()->groupe_id }}<br>
    <strong>Date :</strong> {{ date('d/m/Y') }}
</div>
    </div>

    <table>
        <thead>
            <tr><th>Véhicule</th><th>Période</th><th>Prix/Jour</th><th>Nb Jours</th><th>Total</th></tr>
        </thead>
        <tbody>
            @foreach($locations as $loc)
            <tr>
                <td>{{ $loc->vehicule->marque }} {{ $loc->vehicule->modele }}</td>
                <td>{{ \Carbon\Carbon::parse($loc->date_aller)->format('d/m/y') }} au {{ \Carbon\Carbon::parse($loc->date_retour)->format('d/m/y') }}</td>
                <td>{{ number_format($loc->montant_un, 0, ',', ' ') }}</td>
                <td>{{ $loc->jours }}</td>
                <td>{{ number_format($loc->montant_total, 0, ',', ' ') }}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="4" style="text-align: right; font-weight: bold;">TOTAL À PAYER (FCFA)</td>
                <td style="font-weight: bold;">{{ number_format($locations->sum('montant_total'), 0, ',', ' ') }}</td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 15px; font-size: 13px;">
        <strong>Mode de paiement :</strong>
        <div class="col-paiement">
            <label class="checkbox-item"><input type="checkbox"> Espèces</label>
            <label class="checkbox-item"><input type="checkbox"> Carte Bancaire</label>
            <label class="checkbox-item"><input type="checkbox"> Virement</label>
        </div>
    </div>

    <div style="margin-top: 20px; display: flex; justify-content: space-between; font-size: 13px;">
        <div style="width: 45%;">
            <strong>Détails paiement :</strong><br>
            N° Chèque/Transf. : <input type="text"><br>
            Titulaire : <input type="text">
        </div>
        <div style="margin-top: 40px; display: flex; justify-content: space-between; font-size: 14px;">
        <div style="width: 45%;">
            <strong>Signature Client :</strong><br><br><br>
            __________________________
        </div>
        <div style="width: 45%; text-align: right;">
            <strong>Signature LEVY-SERVICES :</strong><br><br><br>
            __________________________
        </div>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 30px;">
        <button onclick="window.print()" style="...">🖨️ IMPRIMER LA FACTURE</button>
    </div>

</div> </body>
</html>