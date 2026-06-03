<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFactureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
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

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date_reception_facture.required' => 'La date de réception est obligatoire.',
            'numero_facture.required' => 'Le numéro de facture est obligatoire.',
            'fournisseur_id.required' => 'Le fournisseur est obligatoire.',
            'fournisseur_id.exists' => 'Le fournisseur sélectionné est invalide.',
            'montant_ht.required' => 'Le montant HT est obligatoire.',
            'montant_ht.numeric' => 'Le montant HT doit être un nombre.',
            'taux_tva.required' => 'Le taux TVA est obligatoire.',
            'montant_ttc.required' => 'Le montant TTC est obligatoire.',
            'type_facture.required' => 'Le type de facture est obligatoire.',
            'type_facture.in' => 'Le type de facture est invalide.',
            'scan_facture.mimes' => 'Le fichier doit être un PDF, JPG, JPEG ou PNG.',
            'scan_facture.max' => 'Le fichier ne doit pas dépasser 2 Mo.',
        ];
    }
}
