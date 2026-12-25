@extends('layouts.app')
@section('content')
<form method="post" action="/login" class="panel narrow">
    @csrf
    <h1>Connexion</h1>
    <label class="form-label" for="email">Email</label>
    <input class="form-control mb-3" type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
    <label class="form-label" for="password">Mot de passe</label>
    <input class="form-control mb-4" type="password" id="password" name="password" required>
    <button class="btn btn-accent w-100">Se connecter</button>
    <p class="mt-3 mb-0"><a href="/register">Créer un compte</a></p>
</form>
@endsection
