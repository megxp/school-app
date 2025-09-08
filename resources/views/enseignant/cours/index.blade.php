@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-book-open me-2"></i>Mes Cours
                </h1>
                <a href="{{ route('enseignant.cours.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Nouveau Cours
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Statistiques -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Cours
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

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Cours Actifs
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $cours->where('is_active', true)->count() }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Total Téléchargements
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $cours->sum('nb_telechargements') }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-download fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Cours Inactifs
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $cours->where('is_active', false)->count() }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-pause-circle fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Liste des cours -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Liste des Cours</h6>
                </div>
                <div class="card-body">
                    @if($cours->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Titre</th>
                                        <th>Matière</th>
                                        <th>Niveau/Classe</th>
                                        <th>Fichier</th>
                                        <th>Téléchargements</th>
                                        <th>Statut</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cours as $cour)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-file-{{ $cour->fichier_type === 'application/pdf' ? 'pdf' : 'word' }} text-{{ $cour->fichier_type === 'application/pdf' ? 'danger' : 'primary' }} me-2"></i>
                                                    <div>
                                                        <div class="font-weight-bold">{{ $cour->titre }}</div>
                                                        @if($cour->description)
                                                            <small class="text-muted">{{ Str::limit($cour->description, 50) }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-info">{{ $cour->matiere->nom }}</span>
                                            </td>
                                            <td>
                                                <div>
                                                    <span class="badge badge-secondary">{{ $cour->niveau }}</span>
                                                    @if($cour->classe)
                                                        <span class="badge badge-light">{{ $cour->classe }}</span>
                                                    @else
                                                        <span class="badge badge-light">Toutes classes</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <small class="text-muted">{{ $cour->fichier_nom }}</small><br>
                                                    <small class="text-info">{{ $cour->getFileSizeFormatted() }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-success">{{ $cour->nb_telechargements }}</span>
                                            </td>
                                            <td>
                                                @if($cour->is_active)
                                                    <span class="badge badge-success">Actif</span>
                                                @else
                                                    <span class="badge badge-warning">Inactif</span>
                                                @endif
                                            </td>
                                            <td>
                                                <small>{{ $cour->date_publication ? $cour->date_publication->format('d/m/Y H:i') : 'Non définie' }}</small>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('enseignant.cours.show', $cour) }}" 
                                                       class="btn btn-sm btn-outline-info" title="Voir">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('enseignant.cours.edit', $cour) }}" 
                                                       class="btn btn-sm btn-outline-primary" title="Modifier">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('enseignant.cours.toggle-status', $cour) }}" 
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" 
                                                                class="btn btn-sm btn-outline-{{ $cour->is_active ? 'warning' : 'success' }}" 
                                                                title="{{ $cour->is_active ? 'Désactiver' : 'Activer' }}">
                                                            <i class="fas fa-{{ $cour->is_active ? 'pause' : 'play' }}"></i>
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('enseignant.cours.destroy', $cour) }}" 
                                                          method="POST" class="d-inline"
                                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce cours ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $cours->links() }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-book-open fa-3x text-gray-300 mb-3"></i>
                            <h5 class="text-gray-600">Aucun cours disponible</h5>
                            <p class="text-gray-500">Commencez par ajouter votre premier cours.</p>
                            <a href="{{ route('enseignant.cours.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>Ajouter un cours
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
