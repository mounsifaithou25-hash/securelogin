@extends('layouts.app')
@section('content')
<div class="panel narrow danger">
    <h1>Connexion temporairement bloquée</h1>
    <p>Nombre maximum de tentatives atteint. Réessayez dans <strong id="s">{{ $seconds }}</strong> secondes.</p>
    <a class="btn btn-outline-light" href="/login">Retour à la connexion</a>
</div>
<script>
const s = document.getElementById('s');
const end = Date.now() + {{ (int) $seconds }} * 1000;
setInterval(() => s.textContent = Math.max(0, Math.ceil((end - Date.now()) / 1000)), 500);
</script>
@endsection
