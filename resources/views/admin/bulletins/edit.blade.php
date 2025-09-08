@extends('base')

@section('title', 'Modifier le bulletin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-edit"></i> Modifier le bulletin de {{ $bulletin->user->name }}</h1>
        <div class="btn-group">
            <a href="{{ route('admin.bulletins.show', $bulletin) }}" class="btn btn-info">
                <i class="fas fa-eye"></i> Voir
            </a>
            <a href="{{ route('admin.bulletins.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.bulletins.update', $bulletin) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-8">
                <!-- Informations générales -->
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

                <!-- Appréciations par matière -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-book"></i> Appréciations par matière</h5>
                    </div>
                    <div class="card-body">
                        @if($bulletin->bulletinMatieres->isNotEmpty())
                            @foreach($bulletin->bulletinMatieres->sortBy('matiere.nom') as $index => $bulletinMatiere)
                                <div class="card mb-3">
                                    <div class="card-header">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">
                                                {{ $bulletinMatiere->matiere->nom }}
                                                <span class="badge bg-secondary">{{ $bulletinMatiere->matiere->code }}</span>
                                            </h6>
                                            <div>
                                                @if($bulletinMatiere->moyenne_matiere !== null)
                                                    <span class="badge bg-{{ $bulletinMatiere->moyenne_matiere >= 16 ? 'success' : ($bulletinMatiere->moyenne_matiere >= 14 ? 'info' : ($bulletinMatiere->moyenne_matiere >= 12 ? 'warning' : ($bulletinMatiere->moyenne_matiere >= 10 ? 'secondary' : 'danger'))) }}">
                                                        {{ number_format($bulletinMatiere->moyenne_matiere, 2) }}/20
                                                    </span>
                                                @else
                                                    <span class="text-muted">Non évalué</span>
                                                @endif
                                                <span class="badge bg-info">Coeff: {{ $bulletinMatiere->matiere->coefficient_matiere }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <input type="hidden" name="matieres[{{ $index }}][bulletin_matiere_id]" value="{{ $bulletinMatiere->id }}">
                                        <div class="mb-3">
                                            <label for="appreciation_{{ $bulletinMatiere->id }}" class="form-label">Appréciation</label>
                                            <textarea name="matieres[{{ $index }}][appreciation_matiere]" 
                                                      id="appreciation_{{ $bulletinMatiere->id }}" 
                                                      class="form-control" rows="2" 
                                                      placeholder="Saisir l'appréciation pour cette matière...">{{ old('matieres.'.$index.'.appreciation_matiere', $bulletinMatiere->appreciation_matiere) }}</textarea>
                                        </div>
                                        @if($bulletinMatiere->matiere->enseignant)
                                            <small class="text-muted">
                                                <i class="fas fa-user"></i> Enseignant: {{ $bulletinMatiere->matiere->enseignant->name }}
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                Aucune matière disponible pour ce bulletin.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Appréciation générale -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-comment"></i> Appréciation générale</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <textarea name="appreciation_generale" class="form-control" rows="4" 
                                      placeholder="Saisir l'appréciation générale du conseil de classe...">{{ old('appreciation_generale', $bulletin->appreciation_generale) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.bulletins.show', $bulletin) }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Annuler
                    </a>
                    <div class="btn-group">
                        <button type="submit" name="action" value="save" class="btn btn-warning">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                        @if($bulletin->statut === 'brouillon')
                            <button type="submit" name="action" value="save_and_publish" class="btn btn-success">
                                <i class="fas fa-check"></i> Enregistrer et publier
                            </button>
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
                    </div>
                </div>

                <!-- Aide -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Aide</h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="fas fa-lightbulb"></i>
                            <strong>Conseils :</strong>
                            <ul class="mb-0 mt-2">
                                <li>Les moyennes sont calculées automatiquement</li>
                                <li>Personnalisez les appréciations selon les performances</li>
                                <li>L'appréciation générale résume le trimestre</li>
                                <li>Publiez le bulletin pour le rendre visible aux élèves</li>
                            </ul>
                        </div>

                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Attention :</strong><br>
                            Une fois publié, le bulletin sera visible par l'élève et ses parents.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
