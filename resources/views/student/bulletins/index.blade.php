@extends('base')

@section('title', 'Mes bulletins')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-file-alt"></i> Mes bulletins</h1>
        <a href="{{ route('student.notes.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-clipboard-list"></i> Mes notes
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Informations élève -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-user-graduate"></i> 
                {{ auth()->user()->name }} - Classe {{ auth()->user()->niveau }}{{ auth()->user()->classe }}
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <p><strong>Niveau :</strong> {{ auth()->user()->niveau }}</p>
                </div>
                <div class="col-md-3">
                    <p><strong>Classe :</strong> {{ auth()->user()->classe }}</p>
                </div>
                <div class="col-md-3">
                    <p><strong>Année scolaire :</strong> {{ date('Y') }}-{{ date('Y') + 1 }}</p>
                </div>
                <div class="col-md-3">
                    @if($bulletins->isNotEmpty())
                        <p><strong>Moyenne générale :</strong> 
                            <span class="badge bg-info">{{ number_format($bulletins->avg('moyenne_generale'), 2) }}/20</span>
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Évolution des moyennes -->
    @if($bulletins->count() > 1)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> Évolution de mes moyennes</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($bulletins->sortBy('trimestre') as $bulletin)
                        <div class="col-md-4 mb-3">
                            <div class="card border">
                                <div class="card-body text-center">
                                    <h6 class="card-title">{{ $bulletin->trimestre }}{{ $bulletin->trimestre == 1 ? 'er' : 'ème' }} Trimestre</h6>
                                    <h4 class="text-{{ $bulletin->moyenne_generale >= 16 ? 'success' : ($bulletin->moyenne_generale >= 14 ? 'info' : ($bulletin->moyenne_generale >= 12 ? 'warning' : ($bulletin->moyenne_generale >= 10 ? 'secondary' : 'danger'))) }}">
                                        {{ number_format($bulletin->moyenne_generale, 2) }}/20
                                    </h4>
                                    @if($bulletin->rang_classe)
                                        <p class="mb-0">
                                            <span class="badge bg-dark">{{ $bulletin->rang_classe }}{{ $bulletin->rang_classe == 1 ? 'er' : 'ème' }}</span>
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Liste des bulletins -->
    @if($bulletins->isNotEmpty())
        @foreach($bulletins->sortByDesc('trimestre') as $bulletin)
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar"></i> 
                            {{ $bulletin->trimestre }}{{ $bulletin->trimestre == 1 ? 'er' : 'ème' }} Trimestre {{ $bulletin->annee_scolaire }}
                            <span class="badge bg-{{ $bulletin->statut_badge }} ms-2">
                                {{ $bulletin->statut_libelle }}
                            </span>
                        </h5>
                        <div class="btn-group">
                            <a href="{{ route('student.bulletins.show', $bulletin) }}" class="btn btn-outline-info btn-sm">
                                <i class="fas fa-eye"></i> Voir
                            </a>
                            @if($bulletin->statut === 'valide' || $bulletin->statut === 'verrouille')
                                <a href="{{ route('student.bulletins.pdf', $bulletin) }}" class="btn btn-outline-danger btn-sm" target="_blank">
                                    <i class="fas fa-file-pdf"></i> PDF
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <h3 class="text-{{ $bulletin->moyenne_generale >= 16 ? 'success' : ($bulletin->moyenne_generale >= 14 ? 'info' : ($bulletin->moyenne_generale >= 12 ? 'warning' : ($bulletin->moyenne_generale >= 10 ? 'secondary' : 'danger'))) }}">
                                    {{ number_format($bulletin->moyenne_generale, 2) }}/20
                                </h3>
                                <p class="mb-0"><strong>Moyenne générale</strong></p>
                                @if($bulletin->rang_classe)
                                    <p class="mb-0">
                                        <span class="badge bg-dark">{{ $bulletin->rang_classe }}{{ $bulletin->rang_classe == 1 ? 'er' : 'ème' }} rang</span>
                                    </p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-9">
                            @if($bulletin->bulletinMatieres->isNotEmpty())
                                <div class="row">
                                    @foreach($bulletin->bulletinMatieres->sortBy('matiere.nom')->take(6) as $bulletinMatiere)
                                        <div class="col-md-4 mb-2">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small><strong>{{ $bulletinMatiere->matiere->nom }}</strong></small>
                                                @if($bulletinMatiere->moyenne_matiere !== null)
                                                    <span class="badge bg-{{ $bulletinMatiere->moyenne_matiere >= 16 ? 'success' : ($bulletinMatiere->moyenne_matiere >= 14 ? 'info' : ($bulletinMatiere->moyenne_matiere >= 12 ? 'warning' : ($bulletinMatiere->moyenne_matiere >= 10 ? 'secondary' : 'danger'))) }}">
                                                        {{ number_format($bulletinMatiere->moyenne_matiere, 2) }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @if($bulletin->bulletinMatieres->count() > 6)
                                    <p class="text-muted mb-0">
                                        <small>... et {{ $bulletin->bulletinMatieres->count() - 6 }} autre(s) matière(s)</small>
                                    </p>
                                @endif
                            @endif

                            @if($bulletin->appreciation_generale && ($bulletin->statut === 'valide' || $bulletin->statut === 'verrouille'))
                                <div class="mt-3">
                                    <p class="mb-0"><strong>Appréciation générale :</strong></p>
                                    <p class="text-muted mb-0">
                                        <em>{{ Str::limit($bulletin->appreciation_generale, 150) }}</em>
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                <h4>Aucun bulletin disponible</h4>
                <p class="text-muted">
                    Vos bulletins apparaîtront ici une fois qu'ils auront été générés et publiés par l'administration.
                </p>
                <a href="{{ route('student.notes.index') }}" class="btn btn-primary">
                    <i class="fas fa-clipboard-list"></i> Voir mes notes
                </a>
            </div>
        </div>
    @endif

    <div class="mt-3">
        <a href="{{ route('student.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour au tableau de bord
        </a>
    </div>
</div>
@endsection
