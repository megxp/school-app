@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Modifier le cours</h1>

    <form action="{{ route('admin.cours.update', $cours->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nom" class="form-label">Nom du cours</label>
            <input type="text" name="nom" value="{{ $cours->nom }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="professeur_id" class="form-label">Professeur</label>
            <select name="professeur_id" class="form-control" required>
                @foreach($professeurs as $prof)
                    <option value="{{ $prof->id }}" {{ $cours->professeur_id == $prof->id ? 'selected' : '' }}>
                        {{ $prof->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="credit" class="form-label">Crédit</label>
            <input type="number" name="credit" value="{{ $cours->credit }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-warning">Mettre à jour</button>
        <a href="{{ route('admin.cours.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
