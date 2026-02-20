@extends('layouts.admin')
@section('title', 'Commandes')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">📦 Commandes</h5>
    <form action="{{ route('admin.commandes.index') }}" method="GET" class="d-flex gap-2">
        <select name="statut" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Tous les statuts</option>
            @foreach(['en_attente','payee','en_traitement','expediee','livree','annulee'] as $s)
                <option value="{{ $s }}" {{ request('statut') === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Référence</th><th>Client</th><th>Date</th><th>Total</th><th>Paiement</th><th>Statut</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @forelse($commandes as $cmd)
                @php $colors = ['en_attente'=>'warning','payee'=>'info','en_traitement'=>'primary','expediee'=>'secondary','livree'=>'success','annulee'=>'danger']; @endphp
                <tr>
                    <td><code class="small">{{ $cmd->reference }}</code></td>
                    <td><div class="fw-semibold">{{ $cmd->user->nom_complet }}</div><small class="text-muted">{{ $cmd->user->email }}</small></td>
                    <td class="small text-muted">{{ $cmd->created_at->format('d/m/Y') }}</td>
                    <td class="fw-bold" style="color:#4285f4">{{ number_format($cmd->total_ttc, 0, ',', ' ') }} FCFA</td>
                    <td class="small">{{ str_replace('_',' ', $cmd->mode_paiement) }}</td>
                    <td><span class="badge bg-{{ $colors[$cmd->statut] ?? 'secondary' }}">{{ ucfirst(str_replace('_',' ',$cmd->statut)) }}</span></td>
                    <td class="text-end"><a href="{{ route('admin.commandes.show', $cmd) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5 text-muted">Aucune commande</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $commandes->links() }}</div>
</div>
@endsection
