@extends('base')

@section('title', 'Mon bulletin - ' . $bulletin->trimestre . 'e trimestre')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Mon Bulletin - {{ $bulletin->trimestre }} Trimestre</h1>
            <span class="badge bg-{{ $bulletin->statut_badge }} mt-2">
                {{ $bulletin->statut_libelle }}
            </span>
        </div>
        <div>
            @if($bulletin->statut === 'valide' || $bulletin->statut === 'verrouille')
                <a href="{{ route('student.bulletins.pdf', $bulletin) }}" class="btn btn-danger" target="_blank">
                    <i class="fas fa-file-pdf me-1"></i>
                    Télécharger PDF
                </a>
            @endif
            <a href="{{ route('student.bulletins.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>
                Retour
            </a>
        </div>
    </div>

    @if(!$bulletin->is_published)
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Bulletin en cours de préparation</strong><br>
            Ce bulletin n'est pas encore finalisé. Les notes et appréciations peuvent encore être modifiées.
        </div>
    @endif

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
                                                @if($bulletinMatiere->appreciation_matiere && $bulletin->is_published)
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
            @if($bulletin->appreciation_generale && $bulletin->is_published)
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-comment"></i> Appréciation générale</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <p class="mb-0">{{ $bulletin->appreciation_generale }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            <!-- Informations du bulletin -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Informations</h6>
                </div>
                <div class="card-body">
                    <p><strong>Statut :</strong>
                        @if($bulletin->is_published)
                            <span class="badge bg-success">Publié</span>
                        @else
                            <span class="badge bg-warning">En cours</span>
                        @endif
                    </p>
                    <p><strong>Publié le :</strong><br>
                        <small>{{ $bulletin->updated_at ? $bulletin->updated_at->format('d/m/Y à H:i') : '-' }}</small>
                    </p>
                </div>
            </div>

            <!-- Statistiques personnelles -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">Mes statistiques</h6>
                </div>
                <div class="card-body">
                    @php
                        $meilleureNote = $bulletin->bulletinMatieres->max('moyenne_matiere');
                        $plusFaibleNote = $bulletin->bulletinMatieres->min('moyenne_matiere');
                        $nbMatieresReussies = $bulletin->bulletinMatieres->where('moyenne_matiere', '>=', 10)->count();
                        $totalMatieres = $bulletin->bulletinMatieres->count();
                    @endphp
                    
                    <p><strong>Meilleure moyenne :</strong><br>
                        @if($meilleureNote)
                            <span class="badge bg-success">{{ number_format($meilleureNote, 2) }}/20</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </p>
                    <p><strong>Plus faible moyenne :</strong><br>
                        @if($plusFaibleNote)
                            <span class="badge bg-danger">{{ number_format($plusFaibleNote, 2) }}/20</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </p>
                    <p><strong>Matières réussies :</strong><br>
                        <span class="badge bg-info">{{ $nbMatieresReussies }}/{{ $totalMatieres }}</span>
                    </p>
                </div>
            </div>

            <!-- Encouragements -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Encouragements</h6>
                </div>
                <div class="card-body">
                    @if($bulletin->moyenne_generale >= 16)
                        <div class="alert alert-success">
                            <i class="fas fa-trophy"></i>
                            <strong>Excellent travail !</strong><br>
                            Félicitations pour ces excellents résultats. Continue ainsi !
                        </div>
                    @elseif($bulletin->moyenne_generale >= 14)
                        <div class="alert alert-info">
                            <i class="fas fa-thumbs-up"></i>
                            <strong>Bon travail !</strong><br>
                            De bons résultats, tu peux encore t'améliorer.
                        </div>
                    @elseif($bulletin->moyenne_generale >= 12)
                        <div class="alert alert-warning">
                            <i class="fas fa-hand-paper"></i>
                            <strong>Travail satisfaisant</strong><br>
                            Des efforts supplémentaires peuvent t'aider à progresser.
                        </div>
                    @elseif($bulletin->moyenne_generale >= 10)
                        <div class="alert alert-secondary">
                            <i class="fas fa-exclamation"></i>
                            <strong>Peut mieux faire</strong><br>
                            Il faut redoubler d'efforts pour améliorer tes résultats.
                        </div>
                    @else
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Travail insuffisant</strong><br>
                            Des efforts importants sont nécessaires. N'hésite pas à demander de l'aide.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
