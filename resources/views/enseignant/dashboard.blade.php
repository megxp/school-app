@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Tableau de bord - Enseignant</h1>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="card-title">Mes cours</h5>
                    <p class="card-text">Voir et gérer vos cours.</p>
                    <a href="{{ route('admin.cours.index') }}" class="btn btn-primary btn-sm">Gérer mes cours</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="card-title">Mes étudiants</h5>
                    <p class="card-text">Accéder à la liste de vos étudiants et leurs notes.</p>
                    <a href="#" class="btn btn-success btn-sm">Voir étudiants</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
