@extends('layouts.app')

@section('title', 'Statistiques des Paiements')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Statistiques des Paiements</h3>
                    <div class="btn-group">
                        <a href="{{ route('admin.paiements.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Cartes de résumé -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 class="card-title">Total Attendu</h4>
                                            <h2>{{ number_format($totalAttendu, 0, ',', ' ') }} FCFA</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-calculator fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 class="card-title">Total Payé</h4>
                                            <h2>{{ number_format($totalPaye, 0, ',', ' ') }} FCFA</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-check-circle fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 class="card-title">Reste à Payer</h4>
                                            <h2>{{ number_format($totalRestant, 0, ',', ' ') }} FCFA</h2>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Barre de progression -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Progression des Paiements</h5>
                                </div>
                                <div class="card-body">
                                    @php
                                        $pourcentage = $totalAttendu > 0 ? ($totalPaye / $totalAttendu) * 100 : 0;
                                    @endphp
                                    <div class="progress mb-2" style="height: 25px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: {{ $pourcentage }}%" 
                                             aria-valuenow="{{ $pourcentage }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                            {{ number_format($pourcentage, 1) }}%
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <small class="text-muted">Payé: {{ number_format($totalPaye, 0, ',', ' ') }} FCFA</small>
                                        <small class="text-muted">Attendu: {{ number_format($totalAttendu, 0, ',', ' ') }} FCFA</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Graphique des paiements par mois -->
                    @if($paiementsParMois->count() > 0)
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Paiements par Mois ({{ date('Y') }})</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Mois</th>
                                                    <th>Montant</th>
                                                    <th>Progression</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $mois = [
                                                        1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
                                                        5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
                                                        9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
                                                    ];
                                                @endphp
                                                @for($i = 1; $i <= 12; $i++)
                                                    @php
                                                        $paiementMois = $paiementsParMois->where('mois', $i)->first();
                                                        $montantMois = $paiementMois ? $paiementMois->total : 0;
                                                        $pourcentageMois = $totalPaye > 0 ? ($montantMois / $totalPaye) * 100 : 0;
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $mois[$i] }}</td>
                                                        <td>
                                                            <span class="badge bg-info">
                                                                {{ number_format($montantMois, 0, ',', ' ') }} FCFA
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="progress" style="height: 20px;">
                                                                <div class="progress-bar bg-info" 
                                                                     style="width: {{ $pourcentageMois }}%">
                                                                    {{ number_format($pourcentageMois, 1) }}%
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endfor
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
