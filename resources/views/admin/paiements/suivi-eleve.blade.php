@extends('layouts.app')

@section('title', 'Suivi des Paiements par Élève')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Suivi des Paiements par Élève</h3>
                    <div class="btn-group">
                        <a href="{{ route('admin.paiements.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                        <a href="{{ route('admin.paiements.suivi-classe') }}" class="btn btn-info">
                            <i class="fas fa-users"></i> Suivi par Classe
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Élève</th>
                                    <th>Email</th>
                                    <th>Classe</th>
                                    <th>Total Payé</th>
                                    <th>Total Attendu</th>
                                    <th>Reste à Payer</th>
                                    <th>Statut</th>
                                    <th>Dernier Paiement</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($eleves as $eleve)
                                    @php
                                        $totalPaye = $eleve->paiements->sum('montant');
                                        $totalAttendu = \App\Models\FraisScolarite::actifs()->sum('montant');
                                        $reste = $totalAttendu - $totalPaye;
                                        $dernierPaiement = $eleve->paiements->sortByDesc('date')->first();
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $eleve->name }}</strong>
                                        </td>
                                        <td>{{ $eleve->email }}</td>
                                        <td>
                                            @if($eleve->classe_id)
                                                <span class="badge bg-secondary">Classe {{ $eleve->classe_id }}</span>
                                            @else
                                                <span class="text-muted">Non assignée</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-success">
                                                {{ number_format($totalPaye, 0, ',', ' ') }} FCFA
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ number_format($totalAttendu, 0, ',', ' ') }} FCFA
                                            </span>
                                        </td>
                                        <td>
                                            @if($reste > 0)
                                                <span class="badge bg-warning">
                                                    {{ number_format($reste, 0, ',', ' ') }} FCFA
                                                </span>
                                            @else
                                                <span class="badge bg-success">À jour</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($reste <= 0)
                                                <span class="badge bg-success">À jour</span>
                                            @elseif($totalPaye > 0)
                                                <span class="badge bg-warning">Partiel</span>
                                            @else
                                                <span class="badge bg-danger">Impayé</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($dernierPaiement)
                                                <small class="text-muted">
                                                    {{ $dernierPaiement->date ? $dernierPaiement->date->format('d/m/Y') : '-' }}
                                                    <br>{{ number_format($dernierPaiement->montant, 0, ',', ' ') }} FCFA
                                                </small>
                                            @else
                                                <span class="text-muted">Aucun</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.paiements.create') }}?user_id={{ $eleve->id }}" 
                                                   class="btn btn-sm btn-primary" title="Nouveau paiement">
                                                    <i class="fas fa-plus"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-info" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#detailModal{{ $eleve->id }}" 
                                                        title="Détail des paiements">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-4">
                                            <i class="fas fa-users fa-2x mb-2"></i><br>
                                            Aucun élève trouvé
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals pour les détails des paiements -->
@foreach($eleves as $eleve)
    <div class="modal fade" id="detailModal{{ $eleve->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Détail des Paiements - {{ $eleve->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if($eleve->paiements->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Type de Frais</th>
                                        <th>Montant</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($eleve->paiements->sortByDesc('date') as $paiement)
                                        <tr>
                                            <td>{{ $paiement->frais->libelle }}</td>
                                            <td>{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</td>
                                            <td>{{ $paiement->date ? $paiement->date->format('d/m/Y') : '-' }}</td>
                                            <td>
                                                @if($paiement->statut == 'payé')
                                                    <span class="badge bg-success">Payé</span>
                                                @elseif($paiement->statut == 'en_attente')
                                                    <span class="badge bg-warning">En attente</span>
                                                @else
                                                    <span class="badge bg-danger">Annulé</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-inbox fa-2x mb-2"></i><br>
                            Aucun paiement enregistré pour cet élève
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <a href="{{ route('admin.paiements.create') }}?user_id={{ $eleve->id }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouveau Paiement
                    </a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection
