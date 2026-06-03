@extends('layouts.master')

@section('content')
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
</head>
<div class="container mt-5">
    <h2 class="text-center mb-4">Détails de la Facture #{{ $facture->numero_facture }}</h2>

    <table class="table table-bordered">
        <tr><th>Date réception</th><td>{{ $facture->date_reception_facture }}</td></tr>
        <tr><th>Date facture</th><td>{{ $facture->date_facture ?? '—' }}</td></tr>
        <tr><th>Numéro facture</th><td>{{ $facture->numero_facture }}</td></tr>
        <tr><th>Fournisseur</th><td>{{ $facture->fournisseur?->nom ?? '—' }}</td></tr>
        <tr><th>Montant HT</th><td>{{ $facture->montant_ht }}</td></tr>
        <tr><th>TVA (%)</th><td>{{ $facture->taux_tva }}</td></tr>
        <tr><th>Montant TTC</th><td>{{ $facture->montant_ttc }}</td></tr>
        <tr><th>Type</th><td>{{ $facture->type_facture }}</td></tr>
        <tr><th>Entité</th><td>{{ $facture->entite ?? '—' }}</td></tr>
        <tr><th>Objet</th><td>{{ $facture->objet_facture ?? '—' }}</td></tr>
        <tr><th>Remarque</th><td>{{ $facture->remarque ?? '—' }}</td></tr>
        <tr>
            <th>Scan</th>
            <td>
                @if($facture->scan_facture)
                    <a href="{{ asset('storage/' . $facture->scan_facture) }}" target="_blank">Voir le fichier</a>
                @else
                    —
                @endif
            </td>
        </tr>
    </table>

    <a href="{{ route('factures.index') }}" class="btn btn-secondary">Retour à la liste</a>
</div>
@endsection
