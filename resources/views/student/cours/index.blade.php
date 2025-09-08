@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-book-reader me-2"></i>Mes Cours
                </h1>
                <div class="d-flex align-items-center">
                    <span class="badge badge-info me-2">{{ auth()->user()->niveau }}</span>
                    @if(auth()->user()->classe)
                        <span class="badge badge-secondary">Classe {{ auth()->user()->classe }}</span>
                    @endif
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Statistiques -->
            <div class="row mb-4">
                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Cours Disponibles
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $cours->total() }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-book fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Matières Couvertes
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $cours->pluck('matiere.nom')->unique()->count() }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-graduation-cap fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Nouveaux Cette Semaine
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $cours->where('date_publication', '>=', now()->subWeek())->count() }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar-plus fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des cours -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Cours Disponibles</h6>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-filter me-1"></i>Filtrer
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('student.cours.index') }}">Tous les cours</a></li>
                            <li><hr class="dropdown-divider"></li>
                            @foreach($cours->pluck('matiere.nom')->unique() as $matiere)
                                <li><a class="dropdown-item" href="{{ route('student.cours.index', ['matiere' => $matiere]) }}">{{ $matiere }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    @if($cours->count() > 0)
                        <div class="row">
                            @foreach($cours as $cour)
                                <div class="col-lg-6 col-xl-4 mb-4">
                                    <div class="card h-100 shadow-sm border-0">
                                        <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-file-{{ $cour->fichier_type === 'application/pdf' ? 'pdf' : 'word' }} me-2"></i>
                                                <span class="badge badge-light">{{ $cour->matiere->nom }}</span>
                                            </div>
                                            @if($cour->created_at >= now()->subDays(7))
                                                <span class="badge badge-warning">Nouveau</span>
                                            @endif
                                        </div>
                                        <div class="card-body d-flex flex-column">
                                            <h6 class="card-title font-weight-bold">{{ $cour->titre }}</h6>
                                            @if($cour->description)
                                                <p class="card-text text-muted small flex-grow-1">
                                                    {{ Str::limit($cour->description, 100) }}
                                                </p>
                                            @endif
                                            
                                            <div class="mt-auto">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <small class="text-muted">
                                                        <i class="fas fa-user me-1"></i>{{ $cour->enseignant->name }}
                                                    </small>
                                                    <small class="text-muted">
                                                        <i class="fas fa-download me-1"></i>{{ $cour->nb_telechargements }}
                                                    </small>
                                                </div>
                                                
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <small class="text-info">{{ $cour->getFileSizeFormatted() }}</small>
                                                    <small class="text-muted">{{ $cour->date_publication ? $cour->date_publication->format('d/m/Y') : 'Non définie' }}</small>
                                                </div>
                                                
                                                <div class="d-grid gap-2">
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('student.cours.show', $cour) }}" 
                                                           class="btn btn-outline-info btn-sm">
                                                            <i class="fas fa-eye me-1"></i>Voir
                                                        </a>
                                                        <a href="{{ route('student.cours.download', $cour) }}" 
                                                           class="btn btn-primary btn-sm">
                                                            <i class="fas fa-download me-1"></i>Télécharger
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $cours->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-book-open fa-4x text-gray-300 mb-4"></i>
                            <h5 class="text-gray-600">Aucun cours disponible</h5>
                            <p class="text-gray-500">
                                Aucun cours n'est actuellement disponible pour votre niveau 
                                <strong>{{ auth()->user()->niveau }}</strong>
                                @if(auth()->user()->classe)
                                    classe <strong>{{ auth()->user()->classe }}</strong>
                                @endif
                                .
                            </p>
                            <p class="text-gray-500">Vos enseignants ajouteront bientôt du contenu pour réviser.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Conseils pour les étudiants -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-lightbulb me-2"></i>Conseils pour bien réviser
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Téléchargez les cours régulièrement
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Organisez vos fichiers par matière
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Relisez vos cours avant les évaluations
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Posez des questions à vos enseignants
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Prenez des notes personnelles
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Révisez régulièrement, pas seulement avant les examens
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
