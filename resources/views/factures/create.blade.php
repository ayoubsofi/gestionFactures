@extends('layouts.master')

@section('title', "Enregistrement d'une Facture")

@section('content')
<div class="container mt-5">
    <h2 align="center">Enregistrement d'une Facture</h2>

    <form action="{{ route('factures.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <x-form-input name="date_reception_facture" label="Date réception facture" type="date"
            :value="\Carbon\Carbon::now()->format('Y-m-d')" required />

        <x-form-input name="date_facture" label="Date facture" type="date" />

        <x-form-input name="numero_facture" label="Numéro facture" required />

        <x-form-input name="numero_autorisation_dfccb" label="N° autorisation DFCCB" />

        <div class="mb-3">
            <label for="scan_facture" class="form-label">Scan Facture</label>
            <input type="file" name="scan_facture" id="scan_facture" class="form-control">
        </div>

        <x-form-select name="fournisseur_id" label="Fournisseur"
            :options="$fournisseurs->pluck('nom', 'id')->toArray()"
            placeholder="Choisir un fournisseur" required />

        <div class="mb-3 row">
            <div class="col">
                <x-form-input name="montant_ht" label="Montant HT" type="number" step="0.01" required />
            </div>
            <div class="col">
                <x-form-input name="taux_tva" label="TVA (%)" type="number" step="0.01" value="20" required />
            </div>
            <div class="col">
                <x-form-input name="montant_ttc" label="Montant TTC" type="number" step="0.01" required />
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Type Facture</label><br>
            @foreach(['M' => 'Marché', 'C' => 'Consultation', 'Ct' => 'Contrat', 'D' => 'Divers'] as $key => $label)
                <label class="me-3">
                    <input type="radio" name="type_facture" value="{{ $key }}" {{ old('type_facture') == $key ? 'checked' : '' }}> {{ $label }}
                </label>
            @endforeach
        </div>

        <x-form-input name="numero_bl_attachement" label="N° BL/Attachement" />

        <x-form-input name="numero_marche_bc_devis" label="N° Marché/BC/Devis" />

        <x-form-input name="objet_facture" label="Objet" />

        <x-form-select name="entite" label="Entité"
            :options="['DE' => 'DE']"
            placeholder="Sélectionner une entité" />

        <div class="mb-3">
            <label for="remarque" class="form-label">Remarque(s)</label>
            <textarea name="remarque" id="remarque" class="form-control">{{ old('remarque') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary mb-5">Valider</button>
        <button type="reset" class="btn btn-secondary mb-5">Réinitialiser</button>
    </form>
</div>
@endsection
