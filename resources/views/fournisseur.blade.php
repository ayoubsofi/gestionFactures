@extends('layouts.master')

@section('title', 'Gestion fournisseur(s)')

@section('content')
<div class="container py-4">
    <h2 class="text-center text-danger mb-4">Gestion fournisseur(s)</h2>

    <form action="#" method="GET" class="mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-6">
                <label for="name" class="form-label">Fournisseur :</label>
                <input type="text" name="name" class="form-control" placeholder="Saisir le nom du Fournisseur" value="{{ request('name') }}">
            </div>
            <div class="col-md-4">
                <label for="ice" class="form-label">ICE :</label>
                <input type="text" name="ice" class="form-control" placeholder="ICE" value="{{ request('ice') }}">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-dark">Chercher</button>
            </div>
        </div>
        <div class="mt-2 d-flex justify-content-end">
            <a href="#" class="btn btn-secondary">Initialiser</a>
        </div>
    </form>

    <x-data-table :headers="['Fournisseur', 'ICE']" headerClass="table-primary">
        @foreach($fournisseurs as $supplier)
        <tr>
            <td>{{ $supplier->nom }}</td>
            <td>{{ $supplier->ice }}</td>
        </tr>
        @endforeach
    </x-data-table>

    <div class="mt-3 text-center">
        <a href="#" class="btn btn-danger">&lt;&lt;&lt;</a>
    </div>
</div>
@endsection
