@extends('layouts.app')
@section('content')
<form method="post" action="/register" class="panel narrow">
    @csrf
    <h1>Créer un compte</h1>
    @foreach(['name' => ['Nom', 'text'], 'email' => ['Email', 'email'], 'password' => ['Mot de passe', 'password'], 'password_confirmation' => ['Confirmer le mot de passe', 'password']] as $field => [$label, $type])
        <label class="form-label" for="{{ $field }}">{{ $label }}</label>
        <input class="form-control mb-3" type="{{ $type }}" id="{{ $field }}" name="{{ $field }}" @if($type !== 'password') value="{{ old($field) }}" @endif required>
    @endforeach
    <p class="small">8 caractères minimum, avec majuscule, minuscule, chiffre et symbole.</p>
    <button class="btn btn-accent w-100">Créer le compte</button>
    <p class="mt-3 mb-0"><a href="/login">J'ai déjà un compte</a></p>
</form>
@endsection
