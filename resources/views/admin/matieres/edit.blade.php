@extends('base')

@section('title', 'Modifier une matière')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-edit"></i> Modifier la matière: {{ $matiere->nom }}</h4>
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

                    <form action="{{ route('admin.matieres.update', $matiere) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2">Informations de base</h5>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nom" class="form-label">Nom de la matière <span class="text-danger">*</span></label>
                                    <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom', $matiere->nom) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="code" class="form-label">Code matière <span class="text-danger">*</span></label>
                                    <input type="text" name="code" id="code" class="form-control" value="{{ old('code', $matiere->code) }}" required maxlength="10">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="niveau" class="form-label">Niveau scolaire <span class="text-danger">*</span></label>
                                    <select name="niveau" id="niveau" class="form-select" required>
                                        @foreach($niveaux as $niveau)
                                            <option value="{{ $niveau }}" {{ old('niveau', $matiere->niveau) == $niveau ? 'selected' : '' }}>
                                                {{ $niveau }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="coefficient_matiere" class="form-label">Coefficient <span class="text-danger">*</span></label>
                                    <input type="number" name="coefficient_matiere" id="coefficient_matiere" class="form-control" 
                                           value="{{ old('coefficient_matiere', $matiere->coefficient_matiere) }}" step="0.1" min="0.1" max="10" required>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-success border-bottom pb-2">Assignation</h5>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="enseignant_id" class="form-label">Enseignant responsable</label>
                            <select name="enseignant_id" id="enseignant_id" class="form-select">
                                <option value="">Aucun enseignant assigné</option>
                                @foreach($enseignants as $enseignant)
                                    <option value="{{ $enseignant->id }}" {{ old('enseignant_id', $matiere->enseignant_id) == $enseignant->id ? 'selected' : '' }}>
                                        {{ $enseignant->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $matiere->description) }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.matieres.index') }}" class="btn btn-secondary">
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
@endsection
