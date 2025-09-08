@extends('layouts.app')

@section('title', 'Détail du Paiement')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Détail du Paiement #{{ $paiement->id }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.paiements.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Informations du Paiement</h4>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>ID :</strong></td>
                                            <td>{{ $paiement->id }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Élève :</strong></td>
                                            <td>
                                                <strong>{{ $paiement->user->name }}</strong>
                                                <br><small class="text-muted">{{ $paiement->user->email }}</small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Type de Frais :</strong></td>
                                            <td>
                                                <span class="badge bg-info">{{ $paiement->frais->libelle }}</span>
                                                <br><small class="text-muted">{{ $paiement->frais->annee_scolaire }}</small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Montant :</strong></td>
                                            <td><span class="badge bg-success fs-6">{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Date de Paiement :</strong></td>
                                            <td>{{ $paiement->date->format('d/m/Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Statut :</strong></td>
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
                                        @if($paiement->reference)
                                        <tr>
                                            <td><strong>Référence :</strong></td>
                                            <td>{{ $paiement->reference }}</td>
                                        </tr>
                                        @endif
                                        @if($paiement->moyen_paiement)
                                        <tr>
                                            <td><strong>Moyen de Paiement :</strong></td>
                                            <td>{{ $paiement->moyen_paiement }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td><strong>Date de Création :</strong></td>
                                            <td>{{ $paiement->created_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Dernière Modification :</strong></td>
                                            <td>{{ $paiement->updated_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Actions</h4>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('admin.paiements.edit', $paiement) }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i> Modifier
                                        </a>
                                        <a href="{{ route('admin.paiements.create') }}?user_id={{ $paiement->user->id }}" class="btn btn-primary">
                                            <i class="fas fa-plus"></i> Nouveau Paiement pour {{ $paiement->user->name }}
                                        </a>
                                        <a href="{{ route('admin.paiements.suivi-eleve') }}?eleve={{ $paiement->user->id }}" class="btn btn-info">
                                            <i class="fas fa-user"></i> Voir le Suivi de {{ $paiement->user->name }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h4>Informations sur le Frais</h4>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <td><strong>Libellé :</strong></td>
                                            <td>{{ $paiement->frais->libelle }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Montant Attendu :</strong></td>
                                            <td>{{ number_format($paiement->frais->montant, 0, ',', ' ') }} FCFA</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Année Scolaire :</strong></td>
                                            <td>{{ $paiement->frais->annee_scolaire }}</td>
                                        </tr>
                                        @if($paiement->frais->trimestre)
                                        <tr>
                                            <td><strong>Trimestre :</strong></td>
                                            <td>{{ $paiement->frais->trimestre }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td><strong>Statut :</strong></td>
                                            <td>
                                                @if($paiement->frais->actif)
                                                    <span class="badge bg-success">Actif</span>
                                                @else
                                                    <span class="badge bg-danger">Inactif</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
