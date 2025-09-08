@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-edit me-2"></i>Modifier le Cours
                </h1>
                <div>
                    <a href="{{ route('enseignant.cours.show', $cour) }}" class="btn btn-info me-2">
                        <i class="fas fa-eye me-1"></i>Voir
                    </a>
                    <a href="{{ route('enseignant.cours.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Retour
                    </a>
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Modifier "{{ $cour->titre }}"</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('enseignant.cours.update', $cour) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="titre" class="form-label">Titre du cours <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('titre') is-invalid @enderror" 
                                           id="titre" 
                                           name="titre" 
                                           value="{{ old('titre', $cour->titre) }}" 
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
                                            <option value="{{ $matiere->id }}" 
                                                    {{ old('matiere_id', $cour->matiere_id) == $matiere->id ? 'selected' : '' }}>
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
                                      placeholder="Description du contenu du cours...">{{ old('description', $cour->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="niveau" class="form-label">Niveau <span class="text-danger">*</span></label>
                                    <select class="form-select @error('niveau') is-invalid @enderror" 
                                            id="niveau" 
                                            name="niveau" 
                                            required>
                                        <option value="">Sélectionner un niveau</option>
                                        @foreach($niveaux as $niveau)
                                            <option value="{{ $niveau }}" 
                                                    {{ old('niveau', $cour->niveau) == $niveau ? 'selected' : '' }}>
                                                {{ $niveau }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('niveau')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="classe" class="form-label">Classe (optionnel)</label>
                                    <select class="form-select @error('classe') is-invalid @enderror" 
                                            id="classe" 
                                            name="classe">
                                        <option value="">Toutes les classes</option>
                                        <option value="A" {{ old('classe', $cour->classe) == 'A' ? 'selected' : '' }}>A</option>
                                        <option value="B" {{ old('classe', $cour->classe) == 'B' ? 'selected' : '' }}>B</option>
                                        <option value="C" {{ old('classe', $cour->classe) == 'C' ? 'selected' : '' }}>C</option>
                                        <option value="D" {{ old('classe', $cour->classe) == 'D' ? 'selected' : '' }}>D</option>
                                    </select>
                                    @error('classe')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" 
                                               type="checkbox" 
                                               id="is_active" 
                                               name="is_active" 
                                               {{ old('is_active', $cour->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Cours actif (visible par les élèves)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Fichier actuel -->
                        <div class="mb-3">
                            <label class="form-label">Fichier actuel</label>
                            <div class="card bg-light">
                                <div class="card-body py-2">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file-{{ $cour->fichier_type === 'application/pdf' ? 'pdf text-danger' : 'word text-primary' }} me-2"></i>
                                        <div class="flex-grow-1">
                                            <strong>{{ $cour->fichier_nom }}</strong>
                                            <small class="text-muted d-block">{{ $cour->getFileSizeFormatted() }}</small>
                                        </div>
                                        <a href="{{ route('enseignant.cours.download', $cour) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Nouveau fichier (optionnel) -->
                        <div class="mb-4">
                            <label for="fichier" class="form-label">Remplacer le fichier (optionnel)</label>
                            <input type="file" 
                                   class="form-control @error('fichier') is-invalid @enderror" 
                                   id="fichier" 
                                   name="fichier" 
                                   accept=".pdf,.doc,.docx">
                            @error('fichier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Laissez vide pour conserver le fichier actuel. Formats acceptés : PDF, DOC, DOCX. Taille maximum : 10 MB
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Attention :</strong>
                            <ul class="mb-0 mt-2">
                                <li>Si vous remplacez le fichier, l'ancien sera définitivement supprimé</li>
                                <li>Les élèves verront immédiatement les modifications si le cours est actif</li>
                                <li>Le compteur de téléchargements sera conservé</li>
                            </ul>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('enseignant.cours.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Enregistrer les modifications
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
    // Preview file info for new file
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
                <div class="mt-2 p-2 border rounded bg-success bg-opacity-10 border-success">
                    <div class="d-flex align-items-center">
                        <i class="${icon} me-2"></i>
                        <div>
                            <strong>Nouveau fichier : ${file.name}</strong>
                            <small class="text-muted d-block">${fileSize} MB</small>
                        </div>
                    </div>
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
