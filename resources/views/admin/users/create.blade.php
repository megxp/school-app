@extends('base')

@section('title', 'Ajouter un utilisateur')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-user-plus"></i> Ajouter un utilisateur</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.users.store') }}" method="POST">
                        @csrf

                        <!-- Informations personnelles -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2">Informations personnelles</h5>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nom complet <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="telephone" class="form-label">Téléphone</label>
                                    <input type="text" name="telephone" id="telephone" class="form-control" value="{{ old('telephone') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="role" class="form-label">Rôle <span class="text-danger">*</span></label>
                                    <select name="role" id="role" class="form-select" required>
                                        <option value="">Choisir un rôle</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role }}" {{ old('role') == $role ? 'selected' : '' }}>
                                                {{ ucfirst($role) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="adresse" class="form-label">Adresse</label>
                            <textarea name="adresse" id="adresse" class="form-control" rows="2">{{ old('adresse') }}</textarea>
                        </div>

                        <!-- Informations scolaires (pour les élèves) -->
                        <div class="row mb-4" id="classe-section" style="display: none;">
                            <div class="col-12">
                                <h5 class="text-success border-bottom pb-2">Informations scolaires</h5>
                            </div>
                        </div>

                        <div class="row" id="classe-fields" style="display: none;">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="niveau" class="form-label">Niveau scolaire</label>
                                    <select name="niveau" id="niveau" class="form-select">
                                        <option value="">Choisir un niveau</option>
                                        @foreach($niveaux as $niveau)
                                            <option value="{{ $niveau }}" {{ old('niveau') == $niveau ? 'selected' : '' }}>
                                                {{ $niveau }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="classe" class="form-label">Classe</label>
                                    <select name="classe" id="classe" class="form-select">
                                        <option value="">Choisir une classe</option>
                                        @foreach($classes as $classe)
                                            <option value="{{ $classe }}" {{ old('classe') == $classe ? 'selected' : '' }}>
                                                {{ $classe }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Informations sur le mot de passe -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    <strong>Mot de passe :</strong> Un mot de passe par défaut sera généré automatiquement. 
                                    L'utilisateur devra le changer lors de sa première connexion.
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Créer l'utilisateur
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
    const roleSelect = document.getElementById('role');
    const classeSection = document.getElementById('classe-section');
    const classeFields = document.getElementById('classe-fields');

    roleSelect.addEventListener('change', function() {
        if (this.value === 'eleve') {
            classeSection.style.display = 'block';
            classeFields.style.display = 'block';
        } else {
            classeSection.style.display = 'none';
            classeFields.style.display = 'none';
            document.getElementById('niveau').value = '';
            document.getElementById('classe').value = '';
        }
    });

    // Trigger on page load if role is already selected
    if (roleSelect.value === 'eleve') {
        classeSection.style.display = 'block';
        classeFields.style.display = 'block';
    }
});
</script>
@endsection
