@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-book-open me-2"></i>{{ $cour->titre }}
                </h1>
                <div>
                    <a href="{{ route('enseignant.cours.edit', $cour) }}" class="btn btn-primary me-2">
                        <i class="fas fa-edit me-1"></i>Modifier
                    </a>
                    <a href="{{ route('enseignant.cours.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Retour
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- Informations principales -->
                <div class="col-lg-8">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">Détails du Cours</h6>
                            <div>
                                @if($cour->is_active)
                                    <span class="badge badge-success">Actif</span>
                                @else
                                    <span class="badge badge-warning">Inactif</span>
                                @endif
                                <span class="badge badge-info">{{ $cour->matiere->nom }}</span>
                            </div>
                        </div>
                        <div class="card-body">
                            @if($cour->description)
                                <div class="mb-4">
                                    <h6 class="font-weight-bold text-primary mb-2">Description</h6>
                                    <p class="text-gray-700">{{ $cour->description }}</p>
                                </div>
                            @endif

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h6 class="font-weight-bold text-primary mb-2">Informations Générales</h6>
                                    <ul class="list-unstyled">
                                        <li class="mb-2">
                                            <i class="fas fa-book text-info me-2"></i>
                                            <strong>Matière :</strong> {{ $cour->matiere->nom }}
                                        </li>
                                        <li class="mb-2">
                                            <i class="fas fa-layer-group text-info me-2"></i>
                                            <strong>Niveau :</strong> {{ $cour->niveau }}
                                        </li>
                                        @if($cour->classe)
                                            <li class="mb-2">
                                                <i class="fas fa-users text-info me-2"></i>
                                                <strong>Classe :</strong> {{ $cour->classe }}
                                            </li>
                                        @else
                                            <li class="mb-2">
                                                <i class="fas fa-users text-info me-2"></i>
                                                <strong>Classe :</strong> Toutes les classes
                                            </li>
                                        @endif
                                        <li class="mb-2">
                                            <i class="fas fa-calendar text-info me-2"></i>
                                            <strong>Publié le :</strong> {{ $cour->date_publication ? $cour->date_publication->format('d/m/Y à H:i') : 'Non définie' }}
                                        </li>
                                        @if($cour->updated_at != $cour->created_at)
                                            <li class="mb-2">
                                                <i class="fas fa-edit text-info me-2"></i>
                                                <strong>Modifié le :</strong> {{ $cour->updated_at ? $cour->updated_at->format('d/m/Y à H:i') : '-' }}
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="font-weight-bold text-primary mb-2">Fichier</h6>
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-file-{{ $cour->fichier_type === 'application/pdf' ? 'pdf text-danger' : 'word text-primary' }} fa-2x me-3"></i>
                                                <div class="flex-grow-1">
                                                    <div class="font-weight-bold">{{ $cour->fichier_nom }}</div>
                                                    <small class="text-muted">{{ $cour->getFileSizeFormatted() }}</small>
                                                </div>
                                                <a href="{{ route('enseignant.cours.download', $cour) }}" 
                                                   class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions rapides -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="d-grid">
                                        <a href="{{ route('enseignant.cours.download', $cour) }}" 
                                           class="btn btn-outline-primary">
                                            <i class="fas fa-download me-2"></i>
                                            Télécharger le fichier
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <form action="{{ route('enseignant.cours.toggle-status', $cour) }}" 
                                          method="POST" class="d-grid">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                class="btn btn-outline-{{ $cour->is_active ? 'warning' : 'success' }}">
                                            <i class="fas fa-{{ $cour->is_active ? 'pause' : 'play' }} me-2"></i>
                                            {{ $cour->is_active ? 'Désactiver' : 'Activer' }} le cours
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar avec statistiques -->
                <div class="col-lg-4">
                    <!-- Statistiques -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Statistiques</h6>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <div class="h2 mb-0 font-weight-bold text-primary">{{ $cour->nb_telechargements }}</div>
                                <div class="text-gray-600">Téléchargements</div>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-gray-600">Statut</span>
                                @if($cour->is_active)
                                    <span class="badge badge-success">Visible aux élèves</span>
                                @else
                                    <span class="badge badge-warning">Masqué aux élèves</span>
                                @endif
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-gray-600">Ajouté</span>
                                <span class="text-gray-800">{{ $cour->date_publication->diffForHumans() }}</span>
                            </div>
                            
                            @if($cour->updated_at != $cour->created_at)
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-gray-600">Modifié</span>
                                    <span class="text-gray-800">{{ $cour->updated_at->diffForHumans() }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('enseignant.cours.edit', $cour) }}" 
                                   class="btn btn-primary">
                                    <i class="fas fa-edit me-2"></i>Modifier le cours
                                </a>
                                
                                <form action="{{ route('enseignant.cours.toggle-status', $cour) }}" 
                                      method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="btn btn-outline-{{ $cour->is_active ? 'warning' : 'success' }}">
                                        <i class="fas fa-{{ $cour->is_active ? 'pause' : 'play' }} me-2"></i>
                                        {{ $cour->is_active ? 'Désactiver' : 'Activer' }}
                                    </button>
                                </form>
                                
                                <hr>
                                
                                <form action="{{ route('enseignant.cours.destroy', $cour) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement ce cours ? Cette action est irréversible.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="fas fa-trash me-2"></i>Supprimer le cours
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Conseils -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-success">
                                <i class="fas fa-lightbulb me-2"></i>Conseils
                            </h6>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Mettez à jour régulièrement vos cours
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Utilisez des titres descriptifs
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Ajoutez des descriptions détaillées
                                </li>
                                <li class="mb-0">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Surveillez les téléchargements
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
