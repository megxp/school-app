@extends('base')

@section('title', 'Générer des bulletins')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-magic"></i> Générer des bulletins</h1>
        <a href="{{ route('admin.bulletins.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Paramètres de génération</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.bulletins.store') }}" method="POST">
                        @csrf

                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="text-primary border-bottom pb-2">Période</h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="trimestre" class="form-label">Trimestre <span class="text-danger">*</span></label>
                                    <select name="trimestre" id="trimestre" class="form-select" required>
                                        <option value="">Choisir un trimestre</option>
                                        <option value="1" {{ old('trimestre') == '1' ? 'selected' : '' }}>1er Trimestre</option>
                                        <option value="2" {{ old('trimestre') == '2' ? 'selected' : '' }}>2ème Trimestre</option>
                                        <option value="3" {{ old('trimestre') == '3' ? 'selected' : '' }}>3ème Trimestre</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="annee_scolaire" class="form-label">Année scolaire <span class="text-danger">*</span></label>
                                    <input type="text" name="annee_scolaire" id="annee_scolaire" class="form-control" 
                                           value="{{ old('annee_scolaire', date('Y') . '-' . (date('Y') + 1)) }}" 
                                           placeholder="2024-2025" required>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="text-success border-bottom pb-2">Sélection des élèves</h6>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="niveau" class="form-label">Niveau scolaire</label>
                            <select name="niveau" id="niveau" class="form-select" onchange="filterClasses()">
                                <option value="">Tous les niveaux</option>
                                @foreach($niveaux as $niveau)
                                    <option value="{{ $niveau }}" {{ old('niveau') == $niveau ? 'selected' : '' }}>
                                        {{ $niveau }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Laisser vide pour générer pour tous les niveaux</div>
                        </div>

                        <div class="mb-3">
                            <label for="classe" class="form-label">Classe spécifique</label>
                            <select name="classe" id="classe" class="form-select">
                                <option value="">Toutes les classes du niveau</option>
                            </select>
                            <div class="form-text">Optionnel : générer seulement pour une classe spécifique</div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="text-warning border-bottom pb-2">Options</h6>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="recalculer_existants" id="recalculer_existants" 
                                       {{ old('recalculer_existants') ? 'checked' : '' }}>
                                <label class="form-check-label" for="recalculer_existants">
                                    Recalculer les bulletins existants
                                </label>
                                <div class="form-text">Si coché, les bulletins déjà existants seront recalculés avec les nouvelles notes</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="publier_automatiquement" id="publier_automatiquement" 
                                       {{ old('publier_automatiquement') ? 'checked' : '' }}>
                                <label class="form-check-label" for="publier_automatiquement">
                                    Publier automatiquement
                                </label>
                                <div class="form-text">Si coché, les bulletins seront directement publiés (visibles par les élèves)</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.bulletins.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-magic"></i> Générer les bulletins
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Aperçu des données</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Élèves par niveau :</strong>
                        @foreach($elevesParNiveau as $niveau => $count)
                            <div class="d-flex justify-content-between">
                                <span>{{ $niveau }}</span>
                                <span class="badge bg-primary">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="mb-3">
                        <strong>Matières disponibles :</strong>
                        <div class="text-muted">{{ $totalMatieres }} matière(s)</div>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Information :</strong><br>
                        Les bulletins seront générés en calculant automatiquement les moyennes de chaque matière et la moyenne générale pour la période sélectionnée.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const niveauSelect = document.getElementById('niveau');
    const classeSelect = document.getElementById('classe');
    
    // Classes par niveau (vous pouvez adapter selon vos données)
    const classesByNiveau = @json($classesByNiveau ?? []);
    
    function filterClasses() {
        const selectedNiveau = niveauSelect.value;
        
        // Vider les options actuelles
        classeSelect.innerHTML = '<option value="">Toutes les classes du niveau</option>';
        
        if (selectedNiveau && classesByNiveau[selectedNiveau]) {
            classesByNiveau[selectedNiveau].forEach(classe => {
                const option = document.createElement('option');
                option.value = classe;
                option.textContent = selectedNiveau + classe;
                classeSelect.appendChild(option);
            });
        }
    }
    
    // Initialiser au chargement
    filterClasses();
});
</script>
@endsection
