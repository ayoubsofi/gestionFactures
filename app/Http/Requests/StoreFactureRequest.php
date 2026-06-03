<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFactureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date_reception_facture' => 'required|date',
            'date_facture' => 'nullable|date',
            'numero_facture' => 'required|string|max:255',
            'numero_autorisation_dfccb' => 'nullable|string|max:255',
            'scan_facture' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'montant_ht' => 'required|numeric|min:0',
            'taux_tva' => 'required|numeric|min:0|max:100',
            'montant_ttc' => 'required|numeric|min:0',
            'type_facture' => 'required|in:M,C,Ct,D',
            'numero_bl_attachement' => 'nullable|string|max:255',
            'numero_marche_bc_devis' => 'nullable|string|max:255',
            'objet_facture' => 'nullable|string|max:255',
            'entite' => 'nullable|string|max:50',
            'remarque' => 'nullable|string|max:1000',
        ];
    }
}
