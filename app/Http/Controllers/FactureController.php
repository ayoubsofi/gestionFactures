<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Fournisseur;
use App\Models\Marche;
use App\Http\Requests\StoreFactureRequest;
use App\Services\FileUploadService;

class FactureController extends Controller
{
    public function __construct(
        private FileUploadService $fileUploadService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $factures = Facture::all();

        return view('factures.index', compact('factures'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $fournisseurs = Fournisseur::all();
        $marches = Marche::all();

        return view('factures.create', compact('fournisseurs', 'marches'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFactureRequest $request)
    {
        $validatedData = $request->validated();

        $filePath = $this->fileUploadService->upload($request, 'scan_facture', 'factures');
        if ($filePath) {
            $validatedData['scan_facture'] = $filePath;
        }

        $facture = new Facture($validatedData);
        $facture->save();

        return redirect()->route('factures.index')->with('success', 'Facture enregistrée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Facture $facture)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Facture $facture)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreFactureRequest $request, Facture $facture)
    {
        $validatedData = $request->validated();

        $filePath = $this->fileUploadService->upload($request, 'scan_facture', 'factures');
        if ($filePath) {
            $validatedData['scan_facture'] = $filePath;
        }

        $facture->update($validatedData);

        return redirect()->route('factures.index')->with('success', 'Facture mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Facture $facture)
    {
        //
    }
}
