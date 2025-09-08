@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-clipboard-check text-primary me-2"></i>
                    Validation des Bulletins
                </h1>
                <a href="{{ route('admin.bulletins.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>
                    Retour aux bulletins
                </a>
            </div>

            <!-- Bulletins en attente de validation -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-clock me-2"></i>
                        Bulletins en attente de validation
                        <span class="badge bg-dark ms-2">{{ $bulletinsEnAttente->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @if($bulletinsEnAttente->isEmpty())
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                            <p class="text-muted">Aucun bulletin en attente de validation</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Élève</th>
                                        <th>Classe</th>
                                        <th>Trimestre</th>
                                        <th>Année</th>
                                        <th>Moyenne</th>
                                        <th>Soumis le</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bulletinsEnAttente as $bulletin)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                                        {{ substr($bulletin->user->name, 0, 1) }}
                                                    </div>
                                                    <div>
                                                        <strong>{{ $bulletin->user->name }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $bulletin->user->email }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $bulletin->user->niveau }}</span>
                                                <span class="badge bg-secondary">{{ $bulletin->user->classe }}</span>
                                            </td>
                                            <td>{{ $bulletin->trimestre }} Trimestre</td>
                                            <td>{{ $bulletin->annee_scolaire }}</td>
                                            <td>
                                                @if($bulletin->moyenne_generale)
                                                    <span class="badge bg-{{ $bulletin->moyenne_generale >= 10 ? 'success' : 'danger' }}">
                                                        {{ number_format($bulletin->moyenne_generale, 2) }}/20
                                                    </span>
                                                @else
                                                    <span class="text-muted">Non calculée</span>
                                                @endif
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ $bulletin->created_at->format('d/m/Y H:i') }}
                                                </small>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.bulletins.show', $bulletin) }}" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <button type="button" 
                                                            class="btn btn-sm btn-success" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#validationModal{{ $bulletin->id }}">
                                                        <i class="fas fa-check"></i>
                                                        Valider
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Modal de validation -->
                                        <div class="modal fade" id="validationModal{{ $bulletin->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Valider le bulletin</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <form action="{{ route('admin.bulletins.valider', $bulletin) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <p><strong>Élève :</strong> {{ $bulletin->user->name }}</p>
                                                            <p><strong>Classe :</strong> {{ $bulletin->user->niveau }} {{ $bulletin->user->classe }}</p>
                                                            <p><strong>Trimestre :</strong> {{ $bulletin->trimestre }} - {{ $bulletin->annee_scolaire }}</p>
                                                            <p><strong>Moyenne générale :</strong> 
                                                                @if($bulletin->moyenne_generale)
                                                                    {{ number_format($bulletin->moyenne_generale, 2) }}/20
                                                                @else
                                                                    Non calculée
                                                                @endif
                                                            </p>
                                                            
                                                            <div class="mb-3">
                                                                <label for="commentaire_validation{{ $bulletin->id }}" class="form-label">
                                                                    Commentaire de validation (optionnel)
                                                                </label>
                                                                <textarea class="form-control" 
                                                                          id="commentaire_validation{{ $bulletin->id }}" 
                                                                          name="commentaire_validation" 
                                                                          rows="3" 
                                                                          placeholder="Ajoutez un commentaire sur la validation..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                                Annuler
                                                            </button>
                                                            <button type="submit" class="btn btn-success">
                                                                <i class="fas fa-check me-1"></i>
                                                                Valider le bulletin
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Bulletins récemment validés -->
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-check-circle me-2"></i>
                        Bulletins récemment validés
                        <span class="badge bg-light text-dark ms-2">{{ $bulletinsValides->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @if($bulletinsValides->isEmpty())
                        <div class="text-center py-4">
                            <i class="fas fa-history text-muted fa-3x mb-3"></i>
                            <p class="text-muted">Aucun bulletin validé récemment</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Élève</th>
                                        <th>Classe</th>
                                        <th>Trimestre</th>
                                        <th>Moyenne</th>
                                        <th>Rang</th>
                                        <th>Validé par</th>
                                        <th>Date validation</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bulletinsValides as $bulletin)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                                        {{ substr($bulletin->user->name, 0, 1) }}
                                                    </div>
                                                    <strong>{{ $bulletin->user->name }}</strong>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $bulletin->user->niveau }}</span>
                                                <span class="badge bg-secondary">{{ $bulletin->user->classe }}</span>
                                            </td>
                                            <td>{{ $bulletin->trimestre }} - {{ $bulletin->annee_scolaire }}</td>
                                            <td>
                                                @if($bulletin->moyenne_generale)
                                                    <span class="badge bg-{{ $bulletin->moyenne_generale >= 10 ? 'success' : 'danger' }}">
                                                        {{ number_format($bulletin->moyenne_generale, 2) }}/20
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($bulletin->rang_classe)
                                                    <span class="badge bg-warning text-dark">
                                                        {{ $bulletin->rang_classe }}{{ $bulletin->rang_classe == 1 ? 'er' : 'e' }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($bulletin->validateur)
                                                    <small>{{ $bulletin->validateur->name }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($bulletin->date_validation)
                                                    <small class="text-muted">
                                                        {{ $bulletin->date_validation->format('d/m/Y H:i') }}
                                                    </small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $bulletin->statut_badge }}">
                                                    {{ $bulletin->statut_libelle }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.bulletins.show', $bulletin) }}" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    @if($bulletin->statut === 'valide')
                                                        <form action="{{ route('admin.bulletins.verrouiller', $bulletin) }}" 
                                                              method="POST" 
                                                              class="d-inline">
                                                            @csrf
                                                            <button type="submit" 
                                                                    class="btn btn-sm btn-dark"
                                                                    onclick="return confirm('Êtes-vous sûr de vouloir verrouiller ce bulletin ? Cette action est irréversible.')">
                                                                <i class="fas fa-lock"></i>
                                                                Verrouiller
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
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 32px;
    height: 32px;
    font-size: 14px;
    font-weight: bold;
}
</style>
@endsection
