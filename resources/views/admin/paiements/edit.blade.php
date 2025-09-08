@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Modifier un paiement</h1>

    <form action="{{ route('admin.paiements.update', $paiement->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="etudiant_id" class="form-label">Étudiant</label>
            <select name="etudiant_id" class="form-control" required>
                @foreach($etudiants as $etudiant)
                    <option value="{{ $etudiant->id }}" {{ $paiement->etudiant_id == $etudiant->id ? 'selected' : '' }}>
                        {{ $etudiant->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="montant" class="form-label">Montant (DH)</label>
            <input type="number" name="montant" value="{{ $paiement->montant }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-warning">Mettre à jour</button>
        <a href="{{ route('admin.paiements.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
