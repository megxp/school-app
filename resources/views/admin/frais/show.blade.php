@extends('layouts.app')

@section('title', 'Détail du Frais Scolaire')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Détail du Frais Scolaire</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.frais.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Informations du Frais</h4>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Libellé :</strong></td>
                                            <td>{{ $frais->libelle }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Montant :</strong></td>
                                            <td><span class="badge bg-info fs-6">{{ number_format($frais->montant, 0, ',', ' ') }} FCFA</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Année Scolaire :</strong></td>
                                            <td>{{ $frais->annee_scolaire }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Trimestre :</strong></td>
                                            <td>
                                                @if($frais->trimestre)
                                                    <span class="badge bg-secondary">{{ $frais->trimestre }}</span>
                                                @else
                                                    <span class="text-muted">Non spécifié</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Statut :</strong></td>
                                            <td>
                                                @if($frais->actif)
                                                    <span class="badge bg-success">Actif</span>
                                                @else
                                                    <span class="badge bg-danger">Inactif</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @if($frais->description)
                                        <tr>
                                            <td><strong>Description :</strong></td>
                                            <td>{{ $frais->description }}</td>
                                        </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Statistiques</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="border-end">
                                                <h5 class="text-primary">{{ $frais->paiements->count() }}</h5>
                                                <small class="text-muted">Paiements</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <h5 class="text-success">{{ number_format($frais->montant_paye, 0, ',', ' ') }}</h5>
                                            <small class="text-muted">FCFA Payés</small>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="text-center">
                                        <h6>Montant Restant</h6>
                                        <h4 class="text-warning">{{ number_format($frais->montant_restant, 0, ',', ' ') }} FCFA</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($frais->paiements->count() > 0)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Paiements Effectués</h4>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Élève</th>
                                                    <th>Montant</th>
                                                    <th>Date</th>
                                                    <th>Référence</th>
                                                    <th>Moyen</th>
                                                    <th>Statut</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($frais->paiements as $paiement)
                                                <tr>
                                                    <td>{{ $paiement->user->name }}</td>
                                                    <td><span class="badge bg-success">{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</span></td>
                                                    <td>{{ $paiement->date->format('d/m/Y') }}</td>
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
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
