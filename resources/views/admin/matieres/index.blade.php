@extends('base')

@section('title', 'Gestion des matières')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-book"></i> Gestion des matières</h1>
        <a href="{{ route('admin.matieres.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouvelle matière
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($matieresByNiveau->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-book fa-3x text-muted mb-3"></i>
                <h4>Aucune matière créée</h4>
                <p class="text-muted">Commencez par créer des matières pour vos différents niveaux scolaires.</p>
                <a href="{{ route('admin.matieres.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Créer la première matière
                </a>
            </div>
        </div>
    @else
        @foreach($matieresByNiveau as $niveau => $matieres)
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-graduation-cap"></i> {{ $niveau }}
                        <span class="badge bg-light text-dark ms-2">{{ $matieres->count() }} matière(s)</span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Matière</th>
                                    <th>Code</th>
                                    <th>Enseignant</th>
                                    <th>Coefficient</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($matieres as $matiere)
                                    <tr>
                                        <td>
                                            <strong>{{ $matiere->nom }}</strong>
                                            @if($matiere->description)
                                                <br><small class="text-muted">{{ Str::limit($matiere->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $matiere->code }}</span>
                                        </td>
                                        <td>
                                            @if($matiere->enseignant)
                                                <i class="fas fa-user"></i> {{ $matiere->enseignant->name }}
                                            @else
                                                <span class="text-muted">Non assigné</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $matiere->coefficient_matiere }}</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.matieres.show', $matiere) }}" class="btn btn-sm btn-outline-info" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.matieres.edit', $matiere) }}" class="btn btn-sm btn-outline-primary" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.matieres.destroy', $matiere) }}" method="POST" style="display:inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cette matière ?')" title="Supprimer">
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
                </div>
            </div>
        @endforeach
    @endif

    <div class="mt-3">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour au tableau de bord
        </a>
    </div>
</div>
@endsection
