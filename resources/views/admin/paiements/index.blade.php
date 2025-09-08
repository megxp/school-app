@extends('layouts.app')

@section('title', 'Gestion des Paiements')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Gestion des Paiements</h3>
                    <div class="btn-group">
                        <a href="{{ route('admin.paiements.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Nouveau Paiement
                        </a>
                        <a href="{{ route('admin.paiements.statistiques') }}" class="btn btn-info">
                            <i class="fas fa-chart-bar"></i> Statistiques
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Navigation des vues de suivi -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.paiements.index') }}" class="btn btn-outline-primary active">
                                    <i class="fas fa-list"></i> Tous les Paiements
                                </a>
                                <a href="{{ route('admin.paiements.suivi-classe') }}" class="btn btn-outline-info">
                                    <i class="fas fa-users"></i> Suivi par Classe
                                </a>
                                <a href="{{ route('admin.paiements.suivi-eleve') }}" class="btn btn-outline-success">
                                    <i class="fas fa-user"></i> Suivi par Élève
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Élève</th>
                                    <th>Type de Frais</th>
                                    <th>Montant</th>
                                    <th>Date</th>
                                    <th>Référence</th>
                                    <th>Moyen</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($paiements as $paiement)
                                    <tr>
                                        <td>{{ $paiement->id }}</td>
                                        <td>
                                            <strong>{{ $paiement->user->name }}</strong>
                                            <br><small class="text-muted">{{ $paiement->user->email }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $paiement->frais->libelle }}</span>
                                            <br><small class="text-muted">{{ $paiement->frais->annee_scolaire }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</span>
                                        </td>
                                        <td>{{ $paiement->date ? $paiement->date->format('d/m/Y') : '-' }}</td>
                                        <td>{{ $paiement->reference ?? '-' }}</td>
                                        <td>{{ $paiement->moyen_paiement ?? '-' }}</td>
                                        <td>
                                            @if($paiement->statut == 'payé')
                                                <span class="badge bg-success">Payé</span>
                                            @elseif($paiement->statut == 'en_attente')
                                                <span class="badge bg-warning">En attente</span>
                                            @else
                                                <span class="badge bg-danger">Annulé</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.paiements.show', $paiement) }}" class="btn btn-sm btn-info" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.paiements.edit', $paiement) }}" class="btn btn-sm btn-warning" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.paiements.destroy', $paiement) }}" method="POST" class="d-inline"
                                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce paiement ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox fa-2x mb-2"></i><br>
                                            Aucun paiement enregistré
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
@endsection
