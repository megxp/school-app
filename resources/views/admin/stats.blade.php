@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Statistiques - Admin</h1>

    <div class="row">
        <div class="col-md-3">
            <div class="card bg-primary text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title">Étudiants</h5>
                    <p class="card-text">{{ \App\Models\User::where('role', 'eleve')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title">Enseignants</h5>
                    <p class="card-text">{{ \App\Models\User::where('role', 'enseignant')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title">Cours</h5>
                    <p class="card-text">{{ \App\Models\Cours::count() }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-danger text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Paiements</h5>
                    <p class="card-text">{{ \App\Models\Paiement::sum('montant') }} DH</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
