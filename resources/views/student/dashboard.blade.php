@extends('base')

@section('title', 'Tableau de bord élève')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-user-graduate"></i> Bonjour {{ $user->name }}</h1>
        <div class="text-muted">
            <i class="fas fa-calendar"></i> {{ now()->format('d/m/Y') }}
        </div>
    </div>

    <!-- Informations élève -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-id-card"></i> Mes informations</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <p><strong>Nom :</strong> {{ $user->name }}</p>
                </div>
                <div class="col-md-3">
                    <p><strong>Classe :</strong> {{ $user->niveau }}{{ $user->classe }}</p>
                </div>
                <div class="col-md-3">
                    <p><strong>Niveau :</strong> {{ $user->niveau }}</p>
                </div>
                <div class="col-md-3">
                    <p><strong>Email :</strong> {{ $user->email }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-book-reader fa-3x text-info mb-3"></i>
                    <h5>Mes Cours</h5>
                    <p class="text-muted">Accéder aux cours et documents de révision</p>
                    <a href="{{ route('student.cours.index') }}" class="btn btn-info">
                        <i class="fas fa-book-open"></i> Voir mes cours
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-clipboard-list fa-3x text-primary mb-3"></i>
                    <h5>Mes Notes</h5>
                    <p class="text-muted">Consulter toutes mes notes et moyennes</p>
                    <a href="{{ route('student.notes.index') }}" class="btn btn-primary">
                        <i class="fas fa-eye"></i> Voir mes notes
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-file-alt fa-3x text-success mb-3"></i>
                    <h5>Mes Bulletins</h5>
                    <p class="text-muted">Télécharger mes bulletins scolaires</p>
                    <a href="{{ route('student.bulletins.index') }}" class="btn btn-success">
                        <i class="fas fa-download"></i> Mes bulletins
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Mes matières -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-book"></i> Mes matières - Classe {{ $user->niveau }}{{ $user->classe }}</h5>
        </div>
        <div class="card-body">
            @php
                $matieres = \App\Models\Matiere::where('niveau', $user->niveau)->get();
            @endphp
            
            @if($matieres->isNotEmpty())
                <div class="row">
                    @foreach($matieres as $matiere)
                        <div class="col-md-4 mb-3">
                            <div class="card border">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        {{ $matiere->nom }}
                                        <span class="badge bg-secondary">{{ $matiere->code }}</span>
                                    </h6>
                                    <p class="card-text">
                                        <small class="text-muted">
                                            @if($matiere->enseignant)
                                                <i class="fas fa-user"></i> {{ $matiere->enseignant->name }}
                                            @else
                                                <i class="fas fa-user-slash"></i> Non assigné
                                            @endif
                                        </small><br>
                                        <span class="badge bg-info">Coefficient: {{ $matiere->coefficient_matiere }}</span>
                                    </p>
                                    @if($matiere->description)
                                        <p class="card-text">
                                            <small>{{ Str::limit($matiere->description, 80) }}</small>
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    Aucune matière n'est encore disponible pour votre classe.
                </div>
            @endif
        </div>
    </div>

    <!-- Statistiques rapides -->
    @php
        $notes = \App\Models\Note::where('user_id', $user->id)->get();
        $bulletins = \App\Models\Bulletin::where('user_id', $user->id)->where('is_published', true)->get();
    @endphp
    
    @if($notes->isNotEmpty() || $bulletins->isNotEmpty())
        <div class="row">
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4>{{ $notes->count() }}</h4>
                                <p class="mb-0">Notes reçues</p>
                            </div>
                            <i class="fas fa-clipboard-list fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4>{{ $bulletins->count() }}</h4>
                                <p class="mb-0">Bulletins publiés</p>
                            </div>
                            <i class="fas fa-file-alt fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                @if($bulletins->isNotEmpty())
                                    <h4>{{ number_format($bulletins->avg('moyenne_generale'), 2) }}</h4>
                                    <p class="mb-0">Moyenne générale</p>
                                @else
                                    <h4>-</h4>
                                    <p class="mb-0">Pas de moyenne</p>
                                @endif
                            </div>
                            <i class="fas fa-chart-line fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
