@extends('layouts.master')

@section('title', 'Liste factures hors délai')

@section('content')
<div class="container mt-5 container-box">
    <h4 class="mb-4 text-center fw-bold">Liste facture(s) hors délai</h4>

    <x-data-table :headers="['REÇUE LE', 'DATE ÉMISSION', 'FOURNISSEUR', 'FACTURE', 'HT', 'TTC', 'ENTITÉ', 'DÉLAI', 'CHEMIN FACTURE']">
        @foreach($factures as $facture)
        <tr>
            <td>{{ $facture->date_reception_facture }}</td>
            <td>{{ $facture->date_facture }}</td>
            <td>{{ $facture->fournisseur->nom }}</td>
            <td>{{ $facture->numero_facture }}</td>
            <td>{{ $facture->montant_ht }}</td>
            <td>{{ $facture->montant_ttc }}</td>
            <td>{{ $facture->entite }}</td>
            <td>{{ $facture->delai }}</td>
            <td>
                <a href="#"
                    data-bs-toggle="modal"
                    data-bs-target=""
                    onclick="openPDF('{{ asset('storage/' . $facture->scan_facture) }}')">
                    {{ $facture->scan_facture }}
                </a>
            </td>
        </tr>
        @endforeach
    </x-data-table>

    <div class="text-end">
        <button class="btn btn-primary mt-3">🔄 Rafraîchir</button>
    </div>
</div>

@push('scripts')
<script>
    function openPDF(pdfUrl) {
        document.getElementById('pdfViewer').src = pdfUrl;
    }
</script>
@endpush
@endsection
