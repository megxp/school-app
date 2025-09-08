@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Tableau de bord - Étudiant</h1>

    <div class="row">
        <div class="col-md-4">
            <a href="{{ route('student.notes.index') }}" class="text-decoration-none">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Mes Notes</h5>
                        <p class="card-text text-muted">Consulter vos résultats.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('admin.compta.index') }}" class="text-decoration-none">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Ma Comptabilité</h5>
                        <p class="card-text text-muted">Voir vos paiements et statut.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('admin.matieres.index') }}" class="text-decoration-none">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Matières</h5>
                        <p class="card-text text-muted">Voir vos matières et fichiers associés.</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
