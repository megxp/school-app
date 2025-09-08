@extends('layouts.app')

@section('title', 'Gestion des Frais Scolaires')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Gestion des Frais Scolaires</h3>
                    <a href="{{ route('admin.frais.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nouveau Frais
                    </a>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Libellé</th>
                                    <th>Montant</th>
                                    <th>Année Scolaire</th>
                                    <th>Trimestre</th>
                                    <th>Paiements</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($frais as $fraisItem)
                                    <tr>
                                        <td>
                                            <strong>{{ $fraisItem->libelle }}</strong>
                                            @if($fraisItem->description)
                                                <br><small class="text-muted">{{ Str::limit($fraisItem->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ number_format($fraisItem->montant, 0, ',', ' ') }} FCFA</span>
                                        </td>
                                        <td>{{ $fraisItem->annee_scolaire }}</td>
                                        <td>
                                            @if($fraisItem->trimestre)
                                                <span class="badge bg-secondary">{{ $fraisItem->trimestre }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-success">{{ $fraisItem->paiements_count }} paiement(s)</span>
                                        </td>
                                        <td>
                                            @if($fraisItem->actif)
                                                <span class="badge bg-success">Actif</span>
                                            @else
                                                <span class="badge bg-danger">Inactif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.frais.show', $fraisItem) }}" class="btn btn-sm btn-info" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.frais.edit', $fraisItem) }}" class="btn btn-sm btn-warning" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.frais.toggle', $fraisItem) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm {{ $fraisItem->actif ? 'btn-secondary' : 'btn-success' }}" 
                                                            title="{{ $fraisItem->actif ? 'Désactiver' : 'Activer' }}">
                                                        <i class="fas fa-{{ $fraisItem->actif ? 'pause' : 'play' }}"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.frais.destroy', $fraisItem) }}" method="POST" class="d-inline"
                                                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce frais ?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox fa-2x mb-2"></i><br>
                                            Aucun frais scolaire enregistré
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
