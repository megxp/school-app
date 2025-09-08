@extends('base')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Tableau de bord - Admin</h1>
        <div class="text-muted">
            Bienvenue, {{ auth()->user()->name }}
        </div>
    </div>

    <!-- Section principale de gestion des utilisateurs -->
    <div class="row g-4 mb-5">
        <div class="col-12">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-users"></i> Gestion des utilisateurs</h4>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary w-100 h-100 d-flex flex-column justify-content-center align-items-center p-3">
                                <i class="fas fa-list fa-2x mb-2"></i>
                                <h5>Liste des utilisateurs</h5>
                                <p class="text-muted mb-0">Voir tous les utilisateurs</p>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.users.create') }}" class="btn btn-outline-success w-100 h-100 d-flex flex-column justify-content-center align-items-center p-3">
                                <i class="fas fa-user-plus fa-2x mb-2"></i>
                                <h5>Ajouter un utilisateur</h5>
                                <p class="text-muted mb-0">Créer un nouveau compte</p>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.stats') }}" class="btn btn-outline-info w-100 h-100 d-flex flex-column justify-content-center align-items-center p-3">
                                <i class="fas fa-chart-bar fa-2x mb-2"></i>
                                <h5>Statistiques</h5>
                                <p class="text-muted mb-0">Voir les statistiques</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Autres modules -->
    <div class="row g-4">
        <div class="col-md-4">
            <a href="{{ route('admin.cours.index') }}" class="card text-decoration-none shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-book fa-2x text-primary mb-3"></i>
                    <h5>Cours</h5>
                    <p class="text-muted">Créer, modifier ou supprimer des cours</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.paiements.index') }}" class="card text-decoration-none shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-euro-sign fa-2x text-success mb-3"></i>
                    <h5>Paiements</h5>
                    <p class="text-muted">Gérer les paiements des élèves</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.frais.index') }}" class="card text-decoration-none shadow-sm h-100">
                <div class="card-body text-center">
                    <i class="fas fa-money-bill fa-2x text-warning mb-3"></i>
                    <h5>Frais scolaires</h5>
                    <p class="text-muted">Gérer les frais de scolarité</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
