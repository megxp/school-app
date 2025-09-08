@extends('base')

@section('title', 'Modifier un utilisateur')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-user-edit"></i> Modifier un utilisateur</h4>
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

                    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')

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
                                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="telephone" class="form-label">Téléphone</label>
                                    <input type="text" name="telephone" id="telephone" class="form-control" value="{{ old('telephone', $user->telephone) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="role" class="form-label">Rôle <span class="text-danger">*</span></label>
                                    <select name="role" id="role" class="form-select" required>
                                        @foreach($roles as $role)
                                            <option value="{{ $role }}" {{ old('role', $user->role) == $role ? 'selected' : '' }}>
                                                {{ ucfirst($role) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="adresse" class="form-label">Adresse</label>
                            <textarea name="adresse" id="adresse" class="form-control" rows="2">{{ old('adresse', $user->adresse) }}</textarea>
                        </div>

                        <!-- Informations scolaires (pour les élèves) -->
                        <div class="row mb-4" id="classe-section" style="display: {{ old('role', $user->role) == 'eleve' ? 'block' : 'none' }};">
                            <div class="col-12">
                                <h5 class="text-success border-bottom pb-2">Informations scolaires</h5>
                            </div>
                        </div>

                        <div class="row" id="classe-fields" style="display: {{ old('role', $user->role) == 'eleve' ? 'block' : 'none' }};">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="niveau" class="form-label">Niveau scolaire</label>
                                    <select name="niveau" id="niveau" class="form-select">
                                        <option value="">Choisir un niveau</option>
                                        @foreach($niveaux as $niveau)
                                            <option value="{{ $niveau }}" {{ old('niveau', $user->niveau) == $niveau ? 'selected' : '' }}>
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
                                            <option value="{{ $classe }}" {{ old('classe', $user->classe) == $classe ? 'selected' : '' }}>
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
                                <h5 class="text-warning border-bottom pb-2">Mot de passe</h5>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password" class="form-label">Nouveau mot de passe</label>
                                    <input type="password" name="password" id="password" class="form-control" placeholder="Laisser vide pour ne pas changer">
                                    <div class="form-text">Laisser vide si vous ne voulez pas changer le mot de passe</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Statut du mot de passe</label>
                                    <div class="form-control-plaintext">
                                        @if($user->mustChangePassword())
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-exclamation-triangle"></i> Doit changer le mot de passe
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                <i class="fas fa-check"></i> Mot de passe personnalisé
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Mettre à jour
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
});
</script>
@endsection
