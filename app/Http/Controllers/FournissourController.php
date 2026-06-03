<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FournissourController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $fournisseurs = Fournisseur::all();
        } catch (\Throwable $e) {
            Log::error('Failed to load fournisseurs: '.$e->getMessage());

            return redirect('/')->with('error', 'Impossible de charger les fournisseurs.');
        }

        return view('fournisseur', compact('fournisseurs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(501, 'La création de fournisseur n\'est pas encore implémentée.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort(501, 'La création de fournisseur n\'est pas encore implémentée.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        abort(501, 'L\'affichage du fournisseur n\'est pas encore implémenté.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        abort(501, 'La modification de fournisseur n\'est pas encore implémentée.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        abort(501, 'La modification de fournisseur n\'est pas encore implémentée.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        abort(501, 'La suppression de fournisseur n\'est pas encore implémentée.');
    }
}
