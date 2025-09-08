@extends('layouts.app')

@section('title', 'Suivi des Paiements par Classe')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Suivi des Paiements par Classe</h3>
                    <div class="btn-group">
                        <a href="{{ route('admin.paiements.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                        <a href="{{ route('admin.paiements.suivi-eleve') }}" class="btn btn-info">
                            <i class="fas fa-user"></i> Suivi par Élève
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    @forelse($eleves as $classeId => $elevesClasse)
                        <div class="card mb-4">
                            <div class="card-header">
                                <h4 class="mb-0">
                                    <i class="fas fa-users"></i> 
                                    Classe {{ $classeId ?: 'Non assignée' }}
                                    <span class="badge bg-primary ms-2">{{ $elevesClasse->count() }} élève(s)</span>
                                </h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Élève</th>
                                                <th>Email</th>
                                                <th>Total Payé</th>
                                                <th>Total Attendu</th>
                                                <th>Reste à Payer</th>
                                                <th>Statut</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($elevesClasse as $eleve)
                                                @php
                                                    $totalPaye = $eleve->paiements->sum('montant');
                                                    $totalAttendu = \App\Models\FraisScolarite::actifs()->sum('montant');
                                                    $reste = $totalAttendu - $totalPaye;
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <strong>{{ $eleve->name }}</strong>
                                                    </td>
                                                    <td>{{ $eleve->email }}</td>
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
                                                        <div class="btn-group" role="group">
                                                            <a href="{{ route('admin.paiements.create') }}?user_id={{ $eleve->id }}" 
                                                               class="btn btn-sm btn-primary" title="Nouveau paiement">
                                                                <i class="fas fa-plus"></i>
                                                            </a>
                                                            <a href="{{ route('admin.paiements.suivi-eleve') }}?eleve={{ $eleve->id }}" 
                                                               class="btn btn-sm btn-info" title="Détail">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-users fa-3x mb-3"></i>
                            <h4>Aucun élève trouvé</h4>
                            <p>Il n'y a pas d'élèves enregistrés dans le système.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
