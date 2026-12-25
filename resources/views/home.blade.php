@extends('layouts.app')
@section('content')
<div class="panel">
    <h1>Bienvenue, {{ auth()->user()->name }}</h1>
    <p class="mb-0">Rôle : {{ auth()->user()->isAdmin() ? 'Administrateur' : 'Utilisateur' }}</p>
</div>
@endsection
