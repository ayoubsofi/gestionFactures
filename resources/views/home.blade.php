@extends('layouts.master')

@section('title', 'Gestion des Factures')

@section('content')
@push('styles')
<style>
    body {
        background-image: url('{{ asset('images/téléchargement.png') }}');
        background-size: cover;
        background-position: center;
        min-height: 100vh;
    }
</style>
@endpush
@endsection
