@extends('base')

@section('title', 'Accueil')

@section('navbar')
<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">Accueil</a>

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
    <div class="col-md-4">
      <a href="{{ route('enseignant.cours.index') }}" class="text-decoration-none">
        <div class="card shadow-sm h-100 border-primary">
          <div class="card-body">
            <div class="d-flex align-items-center mb-2">
              <i class="fas fa-book-open text-primary me-2"></i>
              <h5 class="card-title mb-0">Mes Cours</h5>
            </div>
            <p class="card-text text-muted">Gérer et déposer des cours pour vos élèves.</p>
            <small class="text-primary">Fichiers PDF, Word acceptés</small>
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-4">
      <a href="{{ route('admin.notes.index') }}" class="text-decoration-none">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <div class="d-flex align-items-center mb-2">
              <i class="fas fa-clipboard-list text-success me-2"></i>
              <h5 class="card-title mb-0">Gestion des Notes</h5>
            </div>
            <p class="card-text text-muted">Saisir et consulter les notes des élèves.</p>
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-4">
      <a href="{{ route('admin.matieres.index') }}" class="text-decoration-none">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <div class="d-flex align-items-center mb-2">
              <i class="fas fa-graduation-cap text-info me-2"></i>
              <h5 class="card-title mb-0">Mes Matières</h5>
            </div>
            <p class="card-text text-muted">Consulter les matières que vous enseignez.</p>
          </div>
        </div>
      </a>
    </div>

    <div class="col-md-4">
      <a href="{{ route('admin.bulletins.index') }}" class="text-decoration-none">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <div class="d-flex align-items-center mb-2">
              <i class="fas fa-file-alt text-warning me-2"></i>
              <h5 class="card-title mb-0">Bulletins</h5>
            </div>
            <p class="card-text text-muted">Consulter et gérer les bulletins scolaires.</p>
          </div>
        </div>
      </a>
    </div>
  </div>
</div>
@endsection
