@extends('base')

@section('title', 'Bulletin de ' . $bulletin->user->name)

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Bulletin de {{ $bulletin->user->name }}</h1>
            <span class="badge bg-{{ $bulletin->statut_badge }} mt-2">
                {{ $bulletin->statut_libelle }}
            </span>
        </div>
        <div>
            @if($bulletin->peutEtreModifie())
                <a href="{{ route('admin.bulletins.edit', $bulletin) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i>
                    Modifier
                </a>
            @endif
            
            @if($bulletin->statut === 'brouillon')
                <form action="{{ route('admin.bulletins.soumettre', $bulletin) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-1"></i>
                        Soumettre pour validation
                    </button>
                </form>
            @endif

            @if($bulletin->statut === 'valide' || $bulletin->statut === 'verrouille')
                <a href="{{ route('admin.bulletins.pdf', $bulletin) }}" class="btn btn-danger" target="_blank">
                    <i class="fas fa-file-pdf me-1"></i>
                    PDF
                </a>
            @endif
            
            <a href="{{ route('admin.bulletins.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                Retour
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- En-tête du bulletin -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user-graduate"></i> 
                        {{ $bulletin->user->name }} - {{ $bulletin->user->niveau }}{{ $bulletin->user->classe }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Trimestre :</strong> {{ $bulletin->trimestre }}{{ $bulletin->trimestre == 1 ? 'er' : 'ème' }}</p>
                            <p><strong>Année scolaire :</strong> {{ $bulletin->annee_scolaire }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Moyenne générale :</strong> 
                                <span class="badge bg-{{ $bulletin->moyenne_generale >= 16 ? 'success' : ($bulletin->moyenne_generale >= 14 ? 'info' : ($bulletin->moyenne_generale >= 12 ? 'warning' : ($bulletin->moyenne_generale >= 10 ? 'secondary' : 'danger'))) }} fs-6">
                                    {{ number_format($bulletin->moyenne_generale, 2) }}/20
                                </span>
                            </p>
                            @if($bulletin->rang_classe)
                                <p><strong>Rang :</strong> 
                                    <span class="badge bg-dark">{{ $bulletin->rang_classe }}{{ $bulletin->rang_classe == 1 ? 'er' : 'ème' }}</span>
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes par matière -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-book"></i> Détail des matières</h5>
                </div>
                <div class="card-body">
                    @if($bulletin->bulletinMatieres->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Matière</th>
                                        <th>Coeff.</th>
                                        <th>Moyenne</th>
                                        <th>Appréciation</th>
                                        <th>Enseignant</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bulletin->bulletinMatieres->sortBy('matiere.nom') as $bulletinMatiere)
                                        <tr>
                                            <td>
                                                <strong>{{ $bulletinMatiere->matiere->nom }}</strong>
                                                <br><small class="text-muted">{{ $bulletinMatiere->matiere->code }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $bulletinMatiere->matiere->coefficient_matiere }}</span>
                                            </td>
                                            <td>
                                                @if($bulletinMatiere->moyenne_matiere !== null)
                                                    <span class="badge bg-{{ $bulletinMatiere->moyenne_matiere >= 16 ? 'success' : ($bulletinMatiere->moyenne_matiere >= 14 ? 'info' : ($bulletinMatiere->moyenne_matiere >= 12 ? 'warning' : ($bulletinMatiere->moyenne_matiere >= 10 ? 'secondary' : 'danger'))) }}">
                                                        {{ number_format($bulletinMatiere->moyenne_matiere, 2) }}/20
                                                    </span>
                                                @else
                                                    <span class="text-muted">Non évalué</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($bulletinMatiere->appreciation_matiere)
                                                    <small>{{ $bulletinMatiere->appreciation_matiere }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($bulletinMatiere->matiere->enseignant)
                                                    <small>{{ $bulletinMatiere->matiere->enseignant->name }}</small>
                                                @else
                                                    <span class="text-muted">Non assigné</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            Aucune note disponible pour ce trimestre.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Appréciation générale -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-comment"></i> Appréciation générale</h5>
                </div>
                <div class="card-body">
                    @if($bulletin->appreciation_generale)
                        <p class="mb-0">{{ $bulletin->appreciation_generale }}</p>
                    @else
                        <p class="text-muted mb-0">Aucune appréciation générale.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Informations du bulletin -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Informations</h6>
                </div>
                <div class="card-body">
                    <p><strong>Statut :</strong>
                        @if($bulletin->statut === 'publie')
                            <span class="badge bg-success">Publié</span>
                        @else
                            <span class="badge bg-warning">Brouillon</span>
                        @endif
                    </p>
                    <p><strong>Créé le :</strong><br>
                        <small>{{ $bulletin->created_at->format('d/m/Y à H:i') }}</small>
                    </p>
                    <p><strong>Modifié le :</strong><br>
                        <small>{{ $bulletin->updated_at->format('d/m/Y à H:i') }}</small>
                    </p>

                    @if($bulletin->statut === 'brouillon')
                        <form method="POST" action="{{ route('admin.bulletins.publier', $bulletin) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success w-100" onclick="return confirm('Publier ce bulletin ?')">
                                <i class="fas fa-check"></i> Publier
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Statistiques de classe -->
            @if($statsClasse)
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Statistiques de classe</h6>
                    </div>
                    <div class="card-body">
                        <p><strong>Moyenne de classe :</strong><br>
                            <span class="badge bg-info">{{ number_format($statsClasse['moyenne_classe'], 2) }}/20</span>
                        </p>
                        <p><strong>Meilleure moyenne :</strong><br>
                            <span class="badge bg-success">{{ number_format($statsClasse['meilleure_moyenne'], 2) }}/20</span>
                        </p>
                        <p><strong>Plus faible moyenne :</strong><br>
                            <span class="badge bg-danger">{{ number_format($statsClasse['plus_faible_moyenne'], 2) }}/20</span>
                        </p>
                        <p><strong>Effectif :</strong> {{ $statsClasse['effectif'] }} élève(s)</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
