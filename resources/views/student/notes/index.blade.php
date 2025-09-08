@extends('base')

@section('title', 'Mes notes')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-clipboard-list"></i> Mes notes</h1>
        <a href="{{ route('student.bulletins.index') }}" class="btn btn-primary">
            <i class="fas fa-file-alt"></i> Mes bulletins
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
                <div class="col-md-4">
                    <p><strong>Niveau :</strong> {{ auth()->user()->niveau }}</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Classe :</strong> {{ auth()->user()->classe }}</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Année scolaire :</strong> {{ date('Y') }}-{{ date('Y') + 1 }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Filtrer mes notes</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <select name="matiere_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Toutes les matières</option>
                        @foreach($matieres as $matiere)
                            <option value="{{ $matiere->id }}" {{ request('matiere_id') == $matiere->id ? 'selected' : '' }}>
                                {{ $matiere->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="trimestre" class="form-select" onchange="this.form.submit()">
                        <option value="">Tous les trimestres</option>
                        <option value="1" {{ request('trimestre') == '1' ? 'selected' : '' }}>1er Trimestre</option>
                        <option value="2" {{ request('trimestre') == '2' ? 'selected' : '' }}>2ème Trimestre</option>
                        <option value="3" {{ request('trimestre') == '3' ? 'selected' : '' }}>3ème Trimestre</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="type_evaluation" class="form-select" onchange="this.form.submit()">
                        <option value="">Tous les types</option>
                        <option value="devoir" {{ request('type_evaluation') == 'devoir' ? 'selected' : '' }}>Devoir</option>
                        <option value="controle" {{ request('type_evaluation') == 'controle' ? 'selected' : '' }}>Contrôle</option>
                        <option value="interrogation" {{ request('type_evaluation') == 'interrogation' ? 'selected' : '' }}>Interrogation</option>
                        <option value="composition" {{ request('type_evaluation') == 'composition' ? 'selected' : '' }}>Composition</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <!-- Moyennes par matière -->
    @if($moyennesParMatiere->isNotEmpty())
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Mes moyennes par matière</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($moyennesParMatiere as $matiere => $moyenne)
                        <div class="col-md-4 mb-3">
                            <div class="card border-left-primary">
                                <div class="card-body">
                                    <h6 class="card-title">{{ $matiere }}</h6>
                                    <h4 class="text-{{ $moyenne >= 16 ? 'success' : ($moyenne >= 14 ? 'info' : ($moyenne >= 12 ? 'warning' : ($moyenne >= 10 ? 'secondary' : 'danger'))) }}">
                                        {{ number_format($moyenne, 2) }}/20
                                    </h4>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Notes groupées par matière et type d'évaluation -->
    @if($notes->isNotEmpty())
        @foreach($notes->groupBy('matiere.nom') as $matiere => $notesMatiere)
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-book"></i> {{ $matiere }}
                            <span class="badge bg-primary ms-2">{{ $notesMatiere->count() }} note(s)</span>
                        </h5>
                        @if($moyennesParMatiere->has($matiere))
                            <span class="badge bg-{{ $moyennesParMatiere[$matiere] >= 16 ? 'success' : ($moyennesParMatiere[$matiere] >= 14 ? 'info' : ($moyennesParMatiere[$matiere] >= 12 ? 'warning' : ($moyennesParMatiere[$matiere] >= 10 ? 'secondary' : 'danger'))) }} fs-6">
                                Moyenne pondérée: {{ number_format($moyennesParMatiere[$matiere], 2) }}/20
                            </span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <!-- Grouper par type d'évaluation -->
                    @foreach($notesMatiere->groupBy('type_evaluation') as $typeEvaluation => $notesType)
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="text-secondary mb-0">
                                    <i class="fas fa-clipboard-check"></i> {{ ucfirst($typeEvaluation) }}
                                </h6>
                                <small class="text-muted">
                                    {{ $notesType->count() }} évaluation(s) - 
                                    Moyenne: <span class="badge bg-info">{{ number_format($notesType->avg('note_on_20'), 2) }}/20</span>
                                </small>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Date</th>
                                            <th>Note</th>
                                            <th>Coeff.</th>
                                            <th>Note pondérée</th>
                                            <th>Commentaire</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($notesType->sortByDesc('date_evaluation') as $note)
                                            <tr>
                                                <td>
                                                    <small>{{ $note->date_evaluation ? $note->date_evaluation->format('d/m/Y') : '-' }}</small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-{{ $note->note_on_20 >= 16 ? 'success' : ($note->note_on_20 >= 14 ? 'info' : ($note->note_on_20 >= 12 ? 'warning' : ($note->note_on_20 >= 10 ? 'secondary' : 'danger'))) }}">
                                                        {{ number_format($note->valeur, 2) }}/{{ $note->note_sur }}
                                                        <small>({{ number_format($note->note_on_20, 2) }}/20)</small>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-secondary">{{ $note->coefficient }}</span>
                                                </td>
                                                <td>
                                                    <strong class="text-primary">{{ number_format($note->note_ponderee, 2) }}</strong>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        {{ $note->commentaire ? Str::limit($note->commentaire, 40) : ($note->observation ? Str::limit($note->observation, 40) : '-') }}
                                                    </small>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    @else
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                <h4>Aucune note trouvée</h4>
                <p class="text-muted">
                    @if(request()->hasAny(['matiere_id', 'trimestre', 'type_evaluation']))
                        Aucune note ne correspond aux filtres sélectionnés.
                        <br>
                        <a href="{{ route('student.notes.index') }}" class="btn btn-sm btn-outline-secondary mt-2">
                            Réinitialiser les filtres
                        </a>
                    @else
                        Vous n'avez pas encore de notes enregistrées.
                    @endif
                </p>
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
