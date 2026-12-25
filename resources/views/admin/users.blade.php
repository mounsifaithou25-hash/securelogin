@extends('layouts.app')
@section('content')
<h1>Utilisateurs</h1>
<div class="table-responsive">
<table class="table align-middle">
    <thead><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>État</th><th>Dernière connexion</th><th>Actions</th></tr></thead>
    <tbody>
    @foreach($users as $u)
        <tr>
            <td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->isAdmin() ? 'Administrateur' : 'Utilisateur' }}</td>
            <td>{{ $u->is_active ? 'Actif' : 'Désactivé' }}</td><td>{{ $u->last_login_at?->format('d/m/Y H:i') ?? 'Jamais' }}</td>
            <td class="d-flex flex-wrap gap-2">
                <a class="btn btn-sm btn-outline-info" href="/admin/attempts?email={{ urlencode($u->email) }}">Historique</a>
                @unless($u->is(auth()->user()))
                    @foreach(['toggle' => $u->is_active ? 'Désactiver' : 'Activer', 'role' => $u->isAdmin() ? 'Retirer le rôle admin' : 'Nommer admin'] as $action => $label)
                        <form method="post" action="/admin/users/{{ $u->id }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-light" name="action" value="{{ $action }}">{{ $label }}</button></form>
                    @endforeach
                @endunless
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
{{ $users->links('pagination::simple-bootstrap-5') }}
@endsection
