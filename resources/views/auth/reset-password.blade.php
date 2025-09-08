@extends('layouts.auth')
@section('title', 'Réinitialiser le mot de passe - École')

@section('content')
    <div class="auth-header">
        <div class="school-logo">
            <i class="fas fa-lock"></i>
        </div>
        <h1>Nouveau mot de passe</h1>
        <p class="subtitle">Définissez votre nouveau mot de passe</p>
    </div>
    
    <div class="auth-body">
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

        <form action="{{ route('password.reset.update') }}" method="post">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            
            <div class="form-floating">
                <input type="email" 
                       name="email" 
                       id="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       placeholder="votre.email@ecole.com"
                       value="{{ old('email') }}" 
                       required>
                <label for="email">
                    <i class="fas fa-envelope me-2"></i>Adresse email
                </label>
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
                <i class="fas fa-save me-2"></i>Réinitialiser le mot de passe
            </button>
        </form>
        
        <div class="text-center">
            <a href="{{ route('login') }}" class="btn-forgot">
                <i class="fas fa-arrow-left me-1"></i>Retour à la connexion
            </a>
        </div>
    </div>
@endsection
