@extends('layouts.app')

@section('title', 'Enregistrer un Paiement')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Enregistrer un Nouveau Paiement</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.paiements.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <form action="{{ route('admin.paiements.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="user_id" class="form-label">Élève <span class="text-danger">*</span></label>
                                    <select name="user_id" class="form-control @error('user_id') is-invalid @enderror" required>
                                        <option value="">-- Sélectionner un élève --</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }} ({{ $user->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="frais_scolarite_id" class="form-label">Type de Frais <span class="text-danger">*</span></label>
                                    <select name="frais_scolarite_id" class="form-control @error('frais_scolarite_id') is-invalid @enderror" required>
                                        <option value="">-- Sélectionner un type de frais --</option>
                                        @foreach($frais as $fraisItem)
                                            <option value="{{ $fraisItem->id }}" {{ old('frais_scolarite_id') == $fraisItem->id ? 'selected' : '' }}>
                                                {{ $fraisItem->libelle }} - {{ number_format($fraisItem->montant, 0, ',', ' ') }} FCFA
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('frais_scolarite_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="montant" class="form-label">Montant Payé (FCFA) <span class="text-danger">*</span></label>
                                    <input type="number" name="montant" class="form-control @error('montant') is-invalid @enderror" 
                                           value="{{ old('montant') }}" min="0" step="0.01" required>
                                    @error('montant')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="date" class="form-label">Date de Paiement <span class="text-danger">*</span></label>
                                    <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" 
                                           value="{{ old('date', date('Y-m-d')) }}" required>
                                    @error('date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="statut" class="form-label">Statut</label>
                                    <select name="statut" class="form-control @error('statut') is-invalid @enderror">
                                        <option value="payé" {{ old('statut', 'payé') == 'payé' ? 'selected' : '' }}>Payé</option>
                                        <option value="en_attente" {{ old('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                        <option value="annulé" {{ old('statut') == 'annulé' ? 'selected' : '' }}>Annulé</option>
                                    </select>
                                    @error('statut')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="reference" class="form-label">Référence</label>
                                    <input type="text" name="reference" class="form-control @error('reference') is-invalid @enderror" 
                                           value="{{ old('reference') }}" placeholder="Ex: REF-2024-001">
                                    @error('reference')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="moyen_paiement" class="form-label">Moyen de Paiement</label>
                                    <select name="moyen_paiement" class="form-control @error('moyen_paiement') is-invalid @enderror">
                                        <option value="">-- Sélectionner --</option>
                                        <option value="Espèces" {{ old('moyen_paiement') == 'Espèces' ? 'selected' : '' }}>Espèces</option>
                                        <option value="Virement" {{ old('moyen_paiement') == 'Virement' ? 'selected' : '' }}>Virement</option>
                                        <option value="Chèque" {{ old('moyen_paiement') == 'Chèque' ? 'selected' : '' }}>Chèque</option>
                                        <option value="Mobile Money" {{ old('moyen_paiement') == 'Mobile Money' ? 'selected' : '' }}>Mobile Money</option>
                                    </select>
                                    @error('moyen_paiement')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Enregistrer le Paiement
                            </button>
                            <a href="{{ route('admin.paiements.index') }}" class="btn btn-secondary">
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
