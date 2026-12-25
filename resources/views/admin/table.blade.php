<div class="table-responsive">
<table class="table align-middle">
    <thead><tr><th>Date et heure</th><th>Email</th><th>Adresse IP</th><th>Statut</th></tr></thead>
    <tbody>
    @forelse($attempts as $a)
        <tr>
            <td>{{ $a->created_at->format('d/m/Y H:i:s') }}</td><td>{{ $a->email }}</td><td>{{ $a->ip_address }}</td>
            <td><span class="badge text-bg-{{ ['success' => 'success', 'failed' => 'warning', 'blocked' => 'danger'][$a->status] }}">{{ ['success' => 'Réussie', 'failed' => 'Échouée', 'blocked' => 'Bloquée'][$a->status] }}</span></td>
        </tr>
    @empty
        <tr><td colspan="4">Aucune tentative enregistrée.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
