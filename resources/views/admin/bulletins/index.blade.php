@extends('base')

@section('title', 'Gestion des bulletins')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-file-alt"></i> Gestion des bulletins</h1>
        <div class="btn-group">
            <a href="{{ route('admin.bulletins.generer') }}" class="btn btn-success">
                <i class="fas fa-magic"></i> Générer bulletins
            </a>
            <a href="{{ route('admin.notes.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-clipboard-list"></i> Gérer notes
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filtres et génération -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Actions rapides</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <a href="{{ route('admin.bulletins.generer') }}" class="btn btn-outline-success w-100">
                        <i class="fas fa-magic"></i><br>
                        <small>Générer nouveaux bulletins</small>
                    </a>
                </div>
                <div class="col-md-3">
                    <form method="GET" class="d-inline w-100">
                        <select name="trimestre" class="form-select" onchange="this.form.submit()">
                            <option value="">Tous les trimestres</option>
                            <option value="1" {{ request('trimestre') == '1' ? 'selected' : '' }}>1er Trimestre</option>
                            <option value="2" {{ request('trimestre') == '2' ? 'selected' : '' }}>2ème Trimestre</option>
                            <option value="3" {{ request('trimestre') == '3' ? 'selected' : '' }}>3ème Trimestre</option>
                        </select>
                    </form>
                </div>
                <div class="col-md-3">
                    <form method="GET" class="d-inline w-100">
                        <input type="hidden" name="trimestre" value="{{ request('trimestre') }}">
                        <select name="niveau" class="form-select" onchange="this.form.submit()">
                            <option value="">Tous les niveaux</option>
                            @foreach($niveaux as $niveau)
                                <option value="{{ $niveau }}" {{ request('niveau') == $niveau ? 'selected' : '' }}>
                                    {{ $niveau }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="col-md-3">
                    <form method="GET" class="d-inline w-100">
                        <input type="hidden" name="trimestre" value="{{ request('trimestre') }}">
                        <input type="hidden" name="niveau" value="{{ request('niveau') }}">
                        <select name="statut" class="form-select" onchange="this.form.submit()">
                            <option value="">Tous les statuts</option>
                            <option value="brouillon" {{ request('statut') == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                            <option value="publie" {{ request('statut') == 'publie' ? 'selected' : '' }}>Publié</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $bulletins->count() }}</h4>
                            <p class="mb-0">Total bulletins</p>
                        </div>
                        <i class="fas fa-file-alt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $bulletins->where('statut', 'publie')->count() }}</h4>
                            <p class="mb-0">Publiés</p>
                        </div>
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $bulletins->where('statut', 'brouillon')->count() }}</h4>
                            <p class="mb-0">Brouillons</p>
                        </div>
                        <i class="fas fa-edit fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $bulletins->avg('moyenne_generale') ? number_format($bulletins->avg('moyenne_generale'), 2) : '0.00' }}</h4>
                            <p class="mb-0">Moyenne générale</p>
                        </div>
                        <i class="fas fa-chart-line fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des bulletins -->
    @if($bulletins->isNotEmpty())
        @foreach($bulletins->groupBy('trimestre') as $trimestre => $bulletinsTrimestre)
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar"></i> {{ $trimestre }}{{ $trimestre == 1 ? 'er' : 'ème' }} Trimestre {{ $bulletinsTrimestre->first()->annee_scolaire }}
                        <span class="badge bg-primary ms-2">{{ $bulletinsTrimestre->count() }} bulletin(s)</span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Élève</th>
                                    <th>Classe</th>
                                    <th>Moyenne générale</th>
                                    <th>Rang</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bulletinsTrimestre->sortBy('user.name') as $bulletin)
                                    <tr>
                                        <td>
                                            <strong>{{ $bulletin->user->name }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ $bulletin->user->niveau }}{{ $bulletin->user->classe }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $bulletin->moyenne_generale >= 16 ? 'success' : ($bulletin->moyenne_generale >= 14 ? 'info' : ($bulletin->moyenne_generale >= 12 ? 'warning' : ($bulletin->moyenne_generale >= 10 ? 'secondary' : 'danger'))) }}">
                                                {{ number_format($bulletin->moyenne_generale, 2) }}/20
                                            </span>
                                        </td>
                                        <td>
                                            @if($bulletin->rang_classe)
                                                <span class="badge bg-dark">{{ $bulletin->rang_classe }}{{ $bulletin->rang_classe == 1 ? 'er' : 'ème' }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($bulletin->statut === 'publie')
                                                <span class="badge bg-success">Publié</span>
                                            @else
                                                <span class="badge bg-warning">Brouillon</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('admin.bulletins.show', $bulletin) }}" class="btn btn-outline-info" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.bulletins.edit', $bulletin) }}" class="btn btn-outline-warning" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="{{ route('admin.bulletins.pdf', $bulletin) }}" class="btn btn-outline-danger" title="PDF" target="_blank">
                                                    <i class="fas fa-file-pdf"></i>
                                                </a>
                                                @if($bulletin->statut === 'brouillon')
                                                    <form method="POST" action="{{ route('admin.bulletins.publier', $bulletin) }}" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-outline-success" title="Publier" onclick="return confirm('Publier ce bulletin ?')">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                <h4>Aucun bulletin trouvé</h4>
                <p class="text-muted">
                    @if(request()->hasAny(['trimestre', 'niveau', 'statut']))
                        Aucun bulletin ne correspond aux filtres sélectionnés.
                        <a href="{{ route('admin.bulletins.index') }}" class="btn btn-sm btn-outline-secondary ms-2">
                            Réinitialiser les filtres
                        </a>
                    @else
                        Vous devez d'abord générer des bulletins.
                    @endif
                </p>
                <a href="{{ route('admin.bulletins.generer') }}" class="btn btn-success">
                    <i class="fas fa-magic"></i> Générer des bulletins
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
@endsection
