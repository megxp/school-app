@extends('layouts.app')

@section('title', 'Modifier le Frais Scolaire')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Modifier le Frais Scolaire</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.frais.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <form action="{{ route('admin.frais.update', $frais) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="libelle" class="form-label">Libellé <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('libelle') is-invalid @enderror" 
                                           id="libelle" name="libelle" value="{{ old('libelle', $frais->libelle) }}" 
                                           placeholder="Ex: Inscription, Trimestre 1, etc." required>
                                    @error('libelle')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="montant" class="form-label">Montant (FCFA) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('montant') is-invalid @enderror" 
                                           id="montant" name="montant" value="{{ old('montant', $frais->montant) }}" 
                                           min="0" step="0.01" required>
                                    @error('montant')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="annee_scolaire" class="form-label">Année Scolaire <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('annee_scolaire') is-invalid @enderror" 
                                           id="annee_scolaire" name="annee_scolaire" value="{{ old('annee_scolaire', $frais->annee_scolaire) }}" 
                                           placeholder="Ex: 2024-2025" required>
                                    @error('annee_scolaire')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="trimestre" class="form-label">Trimestre</label>
                                    <select class="form-control @error('trimestre') is-invalid @enderror" 
                                            id="trimestre" name="trimestre">
                                        <option value="">Sélectionner un trimestre</option>
                                        <option value="Trimestre 1" {{ old('trimestre', $frais->trimestre) == 'Trimestre 1' ? 'selected' : '' }}>Trimestre 1</option>
                                        <option value="Trimestre 2" {{ old('trimestre', $frais->trimestre) == 'Trimestre 2' ? 'selected' : '' }}>Trimestre 2</option>
                                        <option value="Trimestre 3" {{ old('trimestre', $frais->trimestre) == 'Trimestre 3' ? 'selected' : '' }}>Trimestre 3</option>
                                        <option value="Annuel" {{ old('trimestre', $frais->trimestre) == 'Annuel' ? 'selected' : '' }}>Annuel</option>
                                    </select>
                                    @error('trimestre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3" 
                                      placeholder="Description détaillée du frais...">{{ old('description', $frais->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="actif" name="actif" 
                                       {{ old('actif', $frais->actif) ? 'checked' : '' }}>
                                <label class="form-check-label" for="actif">
                                    Actif (ce frais sera disponible pour les paiements)
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Mettre à jour
                            </button>
                            <a href="{{ route('admin.frais.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
