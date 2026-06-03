<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MarcheController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        abort(501, 'La liste des marchés n\'est pas encore implémentée.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(501, 'La création de marché n\'est pas encore implémentée.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort(501, 'La création de marché n\'est pas encore implémentée.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        abort(501, 'L\'affichage du marché n\'est pas encore implémenté.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        abort(501, 'La modification de marché n\'est pas encore implémentée.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        abort(501, 'La modification de marché n\'est pas encore implémentée.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        abort(501, 'La suppression de marché n\'est pas encore implémentée.');
    }
}
