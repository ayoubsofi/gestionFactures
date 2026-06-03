<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFactureRequest;
use App\Models\Facture;
use App\Models\Fournisseur;
use App\Models\Marche;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FactureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $factures = Facture::with('fournisseur')->get();
        } catch (\Throwable $e) {
            Log::error('Failed to load factures: '.$e->getMessage());

            return redirect('/')->with('error', 'Impossible de charger les factures.');
        }

        return view('factures.index', compact('factures'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            $fournisseurs = Fournisseur::all();
            $marches = Marche::all();
        } catch (\Throwable $e) {
            Log::error('Failed to load form data: '.$e->getMessage());

            return redirect()->route('factures.index')
                ->with('error', 'Impossible de charger le formulaire de création.');
        }

        return view('factures.create', compact('fournisseurs', 'marches'));
    }

    public function store(StoreFactureRequest $request)
    {
        $validatedData = $request->validated();

        DB::beginTransaction();
        try {
            if ($request->hasFile('scan_facture')) {
                $path = $request->file('scan_facture')->store('factures', 'public');
                if ($path === false) {
                    throw new \RuntimeException('File upload failed.');
                }
                $validatedData['scan_facture'] = $path;
            }

            $facture = new Facture($validatedData);
            $facture->save();

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Failed to store facture: '.$e->getMessage());

            return back()->withInput()
                ->with('error', 'Erreur lors de l\'enregistrement de la facture : '.$e->getMessage());
        }

        return redirect()->route('factures.index')
            ->with('success', 'Facture enregistrée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Facture $facture)
    {
        $facture->load('fournisseur');

        return view('factures.show', compact('facture'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Facture $facture)
    {
        abort(501, 'La modification de facture n\'est pas encore implémentée.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Facture $facture)
    {
        abort(501, 'La modification de facture n\'est pas encore implémentée.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Facture $facture)
    {
        abort(501, 'La suppression de facture n\'est pas encore implémentée.');
    }
}
