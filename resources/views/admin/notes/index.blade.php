@extends('base')

@section('title', 'Gestion des notes')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-clipboard-list"></i> Gestion des notes</h1>
        <div class="btn-group">
            <a href="{{ route('admin.notes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Ajouter une note
            </a>
            <a href="{{ route('admin.notes.saisie-rapide') }}" class="btn btn-success">
                <i class="fas fa-bolt"></i> Saisie rapide
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Filtres et actions rapides</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="{{ route('admin.notes.saisie-rapide') }}" class="btn btn-outline-success w-100">
                        <i class="fas fa-bolt"></i><br>
                        <small>Saisie rapide par classe</small>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('admin.bulletins.index') }}" class="btn btn-outline-info w-100">
                        <i class="fas fa-file-alt"></i><br>
                        <small>Générer bulletins</small>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('admin.matieres.index') }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-book"></i><br>
                        <small>Gérer matières</small>
                    </a>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-users"></i><br>
                        <small>Gérer élèves</small>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques rapides -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $matieres->count() }}</h4>
                            <p class="mb-0">Matières</p>
                        </div>
                        <i class="fas fa-book fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $eleves->count() }}</h4>
                            <p class="mb-0">Élèves</p>
                        </div>
                        <i class="fas fa-user-graduate fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $eleves->groupBy('niveau')->count() }}</h4>
                            <p class="mb-0">Niveaux</p>
                        </div>
                        <i class="fas fa-layer-group fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $eleves->groupBy('niveau')->map->groupBy('classe')->flatten()->count() }}</h4>
                            <p class="mb-0">Classes</p>
                        </div>
                        <i class="fas fa-chalkboard fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Vue d'ensemble des notes par niveau et classe -->
    @if($matieres->isNotEmpty())
        @foreach($matieres->groupBy('niveau') as $niveau => $matieresNiveau)
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-graduation-cap"></i> {{ $niveau }}
                            <span class="badge bg-primary ms-2">{{ $matieresNiveau->count() }} matière(s)</span>
                        </h5>
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-primary" onclick="toggleNiveauView('{{ $niveau }}')">
                                <i class="fas fa-eye"></i> Vue détaillée
                            </button>
                            <a href="{{ route('admin.notes.saisie-rapide', ['niveau' => $niveau]) }}" class="btn btn-sm btn-success">
                                <i class="fas fa-plus"></i> Ajouter notes
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body" id="niveau-{{ $niveau }}">
                    <!-- Classes du niveau -->
                    @php
                        $classesNiveau = $eleves->where('niveau', $niveau)->groupBy('classe');
                    @endphp
                    
                    @if($classesNiveau->isNotEmpty())
                        <div class="row mb-4">
                            @foreach($classesNiveau as $classe => $elevesClasse)
                                <div class="col-md-6 col-lg-4 mb-3">
                                    <div class="card border-left-primary">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="text-primary mb-1">Classe {{ $classe }}</h6>
                                                    <small class="text-muted">{{ $elevesClasse->count() }} élève(s)</small>
                                                </div>
                                                <div class="text-right">
                                                    @php
                                                        $notesClasse = collect();
                                                        foreach($elevesClasse as $eleve) {
                                                            $notesEleve = \App\Models\Note::where('user_id', $eleve->id)
                                                                ->whereIn('matiere_id', $matieresNiveau->pluck('id'))
                                                                ->get();
                                                            $notesClasse = $notesClasse->merge($notesEleve);
                                                        }
                                                        $moyenneClasse = $notesClasse->isNotEmpty() ? 
                                                            $notesClasse->sum(function($note) { return $note->note_on_20 * $note->coefficient; }) / 
                                                            $notesClasse->sum('coefficient') : 0;
                                                    @endphp
                                                    <span class="badge bg-{{ $moyenneClasse >= 10 ? 'success' : 'warning' }}">
                                                        Moy: {{ number_format($moyenneClasse, 1) }}/20
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <a href="{{ route('admin.notes.classe', ['niveau' => $niveau, 'classe' => $classe]) }}" 
                                                   class="btn btn-sm btn-outline-primary w-100">
                                                    <i class="fas fa-clipboard-list"></i> Gérer les notes
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Matières du niveau -->
                    <div class="niveau-details" id="details-{{ $niveau }}" style="display: none;">
                        <h6 class="text-secondary mb-3">
                            <i class="fas fa-book"></i> Matières enseignées
                        </h6>
                        <div class="row">
                            @foreach($matieresNiveau as $matiere)
                                <div class="col-md-6 col-lg-4 mb-3">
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
                                                <span class="badge bg-info">Coeff: {{ $matiere->coefficient_matiere }}</span>
                                                @php
                                                    $notesMatiere = \App\Models\Note::where('matiere_id', $matiere->id)->count();
                                                @endphp
                                                <span class="badge bg-success">{{ $notesMatiere }} note(s)</span>
                                            </p>
                                            <div class="btn-group w-100">
                                                <a href="{{ route('admin.notes.matiere', $matiere->id) }}" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye"></i> Voir notes
                                                </a>
                                                <a href="{{ route('admin.notes.saisie-rapide', ['matiere_id' => $matiere->id]) }}" class="btn btn-sm btn-success">
                                                    <i class="fas fa-plus"></i> Ajouter
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                <h4>Aucune matière disponible</h4>
                <p class="text-muted">Vous devez d'abord créer des matières avant de pouvoir saisir des notes.</p>
                <a href="{{ route('admin.matieres.create') }}" class="btn btn-primary">
                    <i class="fas fa-book"></i> Créer une matière
                </a>
            </div>
        </div>
    @endif

    <div class="mt-3">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour au tableau de bord
        </a>
    </div>
</div>

<script>
function toggleNiveauView(niveau) {
    const detailsElement = document.getElementById('details-' + niveau);
    const button = event.target.closest('button');
    
    if (detailsElement.style.display === 'none') {
        detailsElement.style.display = 'block';
        button.innerHTML = '<i class="fas fa-eye-slash"></i> Masquer détails';
    } else {
        detailsElement.style.display = 'none';
        button.innerHTML = '<i class="fas fa-eye"></i> Vue détaillée';
    }
}
</script>
@endsection
