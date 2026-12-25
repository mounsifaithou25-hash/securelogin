<!doctype html>
<html lang="fr" data-bs-theme="dark">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>SecureLogin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<nav class="container d-flex flex-wrap gap-3 align-items-center py-3">
    <strong class="brand me-auto">SecureLogin</strong>
    @auth
        @if(auth()->user()->isAdmin())
            <a href="/admin">Tableau de bord</a><a href="/admin/users">Utilisateurs</a><a href="/admin/attempts">Historique</a>
        @endif
        <form method="post" action="/logout">@csrf<button class="btn btn-sm btn-outline-light">Se déconnecter</button></form>
    @endauth
</nav>
<main class="container pb-5">
    @if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    @yield('content')
</main>
</body>
</html>
