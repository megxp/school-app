@extends('layouts.auth')
@section('title', 'Changer le mot de passe - École')

@section('content')
    <div class="auth-header">
        <div class="school-logo">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <h1>Changement requis</h1>
        <p class="subtitle">Vous devez changer votre mot de passe par défaut</p>
    </div>
    
    <div class="auth-body">
        <div class="alert alert-warning mb-4">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Première connexion :</strong> Pour votre sécurité, veuillez définir un nouveau mot de passe.
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.change.update') }}" method="post">
            @csrf
            
            <div class="form-floating">
                <input type="password" 
                       name="current_password" 
                       id="current_password" 
                       class="form-control @error('current_password') is-invalid @enderror" 
                       placeholder="Mot de passe actuel"
                       required>
                <label for="current_password">
                    <i class="fas fa-key me-2"></i>Mot de passe actuel
                </label>
                <div class="form-text mt-2">Entrez le mot de passe fourni par l'administrateur</div>
            </div>

            <div class="form-floating">
                <input type="password" 
                       name="password" 
                       id="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       placeholder="Nouveau mot de passe"
                       required>
                <label for="password">
                    <i class="fas fa-lock me-2"></i>Nouveau mot de passe
                </label>
                <div class="form-text mt-2">Minimum 6 caractères</div>
            </div>

            <div class="form-floating">
                <input type="password" 
                       name="password_confirmation" 
                       id="password_confirmation" 
                       class="form-control" 
                       placeholder="Confirmer le mot de passe"
                       required>
                <label for="password_confirmation">
                    <i class="fas fa-lock me-2"></i>Confirmer le mot de passe
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-login">
                <i class="fas fa-save me-2"></i>Changer le mot de passe
            </button>
        </form>
        
        <div class="text-center">
            <small class="text-muted">
                <i class="fas fa-shield-alt me-1"></i>
                Une fois changé, vous accéderez à toutes les fonctionnalités
            </small>
        </div>
    </div>
@endsection
