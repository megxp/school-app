@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-plus me-2"></i>Nouveau Cours
                </h1>
                <a href="{{ route('enseignant.cours.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Retour
                </a>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations du Cours</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('enseignant.cours.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="titre" class="form-label">Titre du cours <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('titre') is-invalid @enderror" 
                                           id="titre" 
                                           name="titre" 
                                           value="{{ old('titre') }}" 
                                           required>
                                    @error('titre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="matiere_id" class="form-label">Matière <span class="text-danger">*</span></label>
                                    <select class="form-select @error('matiere_id') is-invalid @enderror" 
                                            id="matiere_id" 
                                            name="matiere_id" 
                                            required>
                                        <option value="">Sélectionner une matière</option>
                                        @foreach($matieres as $matiere)
                                            <option value="{{ $matiere->id }}" {{ old('matiere_id') == $matiere->id ? 'selected' : '' }}>
                                                {{ $matiere->nom }} ({{ $matiere->niveau }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('matiere_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="3" 
                                      placeholder="Description du contenu du cours...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="niveau" class="form-label">Niveau <span class="text-danger">*</span></label>
                                    <select class="form-select @error('niveau') is-invalid @enderror" 
                                            id="niveau" 
                                            name="niveau" 
                                            required>
                                        <option value="">Sélectionner un niveau</option>
                                        @foreach($niveaux as $niveau)
                                            <option value="{{ $niveau }}" {{ old('niveau') == $niveau ? 'selected' : '' }}>
                                                {{ $niveau }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('niveau')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="classe" class="form-label">Classe (optionnel)</label>
                                    <select class="form-select @error('classe') is-invalid @enderror" 
                                            id="classe" 
                                            name="classe">
                                        <option value="">Toutes les classes</option>
                                        <option value="A" {{ old('classe') == 'A' ? 'selected' : '' }}>A</option>
                                        <option value="B" {{ old('classe') == 'B' ? 'selected' : '' }}>B</option>
                                        <option value="C" {{ old('classe') == 'C' ? 'selected' : '' }}>C</option>
                                        <option value="D" {{ old('classe') == 'D' ? 'selected' : '' }}>D</option>
                                    </select>
                                    @error('classe')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Laissez vide pour rendre le cours accessible à toutes les classes du niveau</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="fichier" class="form-label">Fichier du cours <span class="text-danger">*</span></label>
                            <input type="file" 
                                   class="form-control @error('fichier') is-invalid @enderror" 
                                   id="fichier" 
                                   name="fichier" 
                                   accept=".pdf,.doc,.docx" 
                                   required>
                            @error('fichier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Formats acceptés : PDF, DOC, DOCX. Taille maximum : 10 MB
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-lightbulb me-2"></i>
                            <strong>Conseils :</strong>
                            <ul class="mb-0 mt-2">
                                <li>Utilisez un titre descriptif pour faciliter la recherche</li>
                                <li>Ajoutez une description détaillée du contenu</li>
                                <li>Vérifiez que le fichier est bien formaté et lisible</li>
                                <li>Le cours sera automatiquement activé après création</li>
                            </ul>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('enseignant.cours.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Enregistrer le cours
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Preview file info
    const fileInput = document.getElementById('fichier');
    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            const fileType = file.type;
            
            let icon = 'fas fa-file';
            if (fileType.includes('pdf')) {
                icon = 'fas fa-file-pdf text-danger';
            } else if (fileType.includes('word') || fileType.includes('document')) {
                icon = 'fas fa-file-word text-primary';
            }
            
            const preview = `
                <div class="mt-2 p-2 border rounded bg-light">
                    <i class="${icon} me-2"></i>
                    <strong>${file.name}</strong> (${fileSize} MB)
                </div>
            `;
            
            // Remove existing preview
            const existingPreview = fileInput.parentNode.querySelector('.file-preview');
            if (existingPreview) {
                existingPreview.remove();
            }
            
            // Add new preview
            const previewDiv = document.createElement('div');
            previewDiv.className = 'file-preview';
            previewDiv.innerHTML = preview;
            fileInput.parentNode.appendChild(previewDiv);
        }
    });
});
</script>
@endsection
