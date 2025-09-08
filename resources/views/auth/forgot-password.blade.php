@extends('layouts.auth')
@section('title', 'Mot de passe oublié - École')

@section('content')
    <div class="auth-header">
        <div class="school-logo">
            <i class="fas fa-key"></i>
        </div>
        <h1>Mot de passe oublié</h1>
        <p class="subtitle">Saisissez votre email pour réinitialiser votre mot de passe</p>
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
                    {{ $error }}
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.forgot.send') }}" method="post">
            @csrf
            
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

            <button type="submit" class="btn btn-primary btn-login">
                <i class="fas fa-paper-plane me-2"></i>Envoyer le lien de réinitialisation
            </button>
        </form>
        
        <div class="text-center">
            <a href="{{ route('login') }}" class="btn-forgot">
                <i class="fas fa-arrow-left me-1"></i>Retour à la connexion
            </a>
        </div>
    </div>
@endsection
