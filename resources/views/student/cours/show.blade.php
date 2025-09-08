@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-book-open me-2"></i>{{ $cour->titre }}
                </h1>
                <a href="{{ route('student.cours.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Retour aux cours
                </a>
            </div>

            <div class="row">
                <!-- Informations du cours -->
                <div class="col-lg-8">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-gradient-primary text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold">Détails du Cours</h6>
                                <span class="badge badge-light">{{ $cour->matiere->nom }}</span>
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
                                    <h6 class="font-weight-bold text-primary mb-2">Informations</h6>
                                    <ul class="list-unstyled">
                                        <li class="mb-2">
                                            <i class="fas fa-user text-info me-2"></i>
                                            <strong>Enseignant :</strong> {{ $cour->enseignant->name }}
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
                                        @endif
                                        <li class="mb-2">
                                            <i class="fas fa-calendar text-info me-2"></i>
                                            <strong>Publié le :</strong> {{ $cour->date_publication ? $cour->date_publication->format('d/m/Y à H:i') : 'Non définie' }}
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="font-weight-bold text-primary mb-2">Fichier</h6>
                                    <ul class="list-unstyled">
                                        <li class="mb-2">
                                            <i class="fas fa-file-{{ $cour->fichier_type === 'application/pdf' ? 'pdf text-danger' : 'word text-primary' }} me-2"></i>
                                            <strong>Nom :</strong> {{ $cour->fichier_nom }}
                                        </li>
                                        <li class="mb-2">
                                            <i class="fas fa-weight text-info me-2"></i>
                                            <strong>Taille :</strong> {{ $cour->getFileSizeFormatted() }}
                                        </li>
                                        <li class="mb-2">
                                            <i class="fas fa-download text-info me-2"></i>
                                            <strong>Téléchargements :</strong> {{ $cour->nb_telechargements }}
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Action de téléchargement -->
                            <div class="text-center">
                                <a href="{{ route('student.cours.download', $cour) }}" 
                                   class="btn btn-primary btn-lg">
                                    <i class="fas fa-download me-2"></i>
                                    Télécharger le cours
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar avec informations supplémentaires -->
                <div class="col-lg-4">
                    <!-- Statistiques du cours -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Statistiques</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-gray-600">Popularité</span>
                                <span class="badge badge-success">{{ $cour->nb_telechargements }} téléchargements</span>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-gray-600">Ajouté</span>
                                <span class="text-gray-800">{{ $cour->date_publication->diffForHumans() }}</span>
                            </div>
                            
                            @if($cour->updated_at != $cour->created_at)
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-gray-600">Mis à jour</span>
                                    <span class="text-gray-800">{{ $cour->updated_at->diffForHumans() }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Autres cours de la même matière -->
                    @php
                        $autresCours = \App\Models\Cours::with('enseignant')
                            ->where('matiere_id', $cour->matiere_id)
                            ->where('id', '!=', $cour->id)
                            ->active()
                            ->forNiveau(auth()->user()->niveau)
                            ->when(auth()->user()->classe, function($query) {
                                return $query->where(function($q) {
                                    $q->forClasse(auth()->user()->classe)->orWhereNull('classe');
                                });
                            })
                            ->orderBy('date_publication', 'desc')
                            ->limit(5)
                            ->get();
                    @endphp

                    @if($autresCours->count() > 0)
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    Autres cours de {{ $cour->matiere->nom }}
                                </h6>
                            </div>
                            <div class="card-body">
                                @foreach($autresCours as $autreCour)
                                    <div class="d-flex align-items-center mb-3 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                        <i class="fas fa-file-{{ $autreCour->fichier_type === 'application/pdf' ? 'pdf text-danger' : 'word text-primary' }} me-2"></i>
                                        <div class="flex-grow-1">
                                            <a href="{{ route('student.cours.show', $autreCour) }}" 
                                               class="text-decoration-none">
                                                <div class="font-weight-bold text-gray-800">
                                                    {{ Str::limit($autreCour->titre, 30) }}
                                                </div>
                                                <small class="text-muted">
                                                    {{ $autreCour->date_publication ? $autreCour->date_publication->format('d/m/Y') : 'Non définie' }}
                                                </small>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                                
                                <div class="text-center mt-3">
                                    <a href="{{ route('student.cours.index', ['matiere' => $cour->matiere->nom]) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        Voir tous les cours
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Conseils de révision -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-success">
                                <i class="fas fa-lightbulb me-2"></i>Conseils de révision
                            </h6>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Lisez le cours plusieurs fois
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Prenez des notes personnelles
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Faites des exercices d'application
                                </li>
                                <li class="mb-0">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Posez des questions en classe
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
