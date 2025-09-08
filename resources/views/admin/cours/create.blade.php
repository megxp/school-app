@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Ajouter un cours</h1>

    <form action="{{ route('admin.cours.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="titre" class="form-label">Titre du cours</label>
            <input type="text" name="titre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label for="fichier" class="form-label">Fichier</label>
            <input type="text" name="fichier" class="form-control" placeholder="Chemin du fichier" required>
        </div>

        <div class="mb-3">
            <label for="matiere_id" class="form-label">Matière</label>
            <select name="matiere_id" class="form-control" required>
                <option value="">-- Sélectionner une matière --</option>
                <!-- TODO: Add matieres list -->
            </select>
        </div>

        <div class="mb-3">
            <label for="classe_id" class="form-label">Classe</label>
            <select name="classe_id" class="form-control" required>
                <option value="">-- Sélectionner une classe --</option>
                <!-- TODO: Add classes list -->
            </select>
        </div>

        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="{{ route('admin.cours.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
