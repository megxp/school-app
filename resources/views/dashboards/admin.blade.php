@extends('base')

@section('title', 'Dashboard Admin')

@section('navbar')
<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">Dashboard Admin</a>

    <div class="ms-auto d-flex align-items-center gap-3">
      <span class="text-muted">Connecté : {{ auth()->user()->name }}</span>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-danger btn-sm">Déconnexion</button>
      </form>
    </div>
  </div>
</nav>
@endsection

@section('content')
<div class="py-4">
  <div class="row g-4">

    <!-- Gestion des utilisateurs -->
    <div class="col-md-4">
                      <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title mb-2">Utilisateurs</h5>
            <p class="card-text text-muted">Gérer élèves, enseignants et admins.</p>
          </div>
        </div>
      </a>
    </div>

    <!-- Gestion des matières -->
    <div class="col-md-4">
                      <a href="{{ route('admin.matieres.index') }}" class="text-decoration-none">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title mb-2">Matières</h5>
            <p class="card-text text-muted">Voir, ajouter ou modifier les matières.</p>
          </div>
        </div>
      </a>
    </div>

    <!-- Gestion des cours -->
    <div class="col-md-4">
                      <a href="{{ route('admin.cours.index') }}" class="text-decoration-none">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title mb-2">Cours & fichiers</h5>
            <p class="card-text text-muted">Gérer les cours et les ressources associées.</p>
          </div>
        </div>
      </a>
    </div>

    <!-- Gestion des notes -->
    <div class="col-md-4">
                      <a href="{{ route('admin.notes.index') }}" class="text-decoration-none">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title mb-2">Notes</h5>
            <p class="card-text text-muted">Consulter et modifier les notes des élèves.</p>
          </div>
        </div>
      </a>
    </div>

    <!-- Suivi des paiements -->
    <div class="col-md-4">
                      <a href="{{ route('admin.paiements.index') }}" class="text-decoration-none">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title mb-2">Paiements</h5>
            <p class="card-text text-muted">Suivi des paiements et frais scolaires.</p>
          </div>
        </div>
      </a>
    </div>

    <!-- Statistiques -->
    <div class="col-md-4">
                      <a href="{{ route('admin.stats') }}" class="text-decoration-none">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title mb-2">Statistiques</h5>
            <p class="card-text text-muted">Visualiser les données globales de l'école.</p>
          </div>
        </div>
      </a>
    </div>

  </div>
</div>
@endsection
