@extends('layouts.app')

@section('title', 'Gestion des Classes')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-chalkboard-teacher"></i> Mes Classes</h1>
        <span class="role-badge role-enseignant">Enseignant</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Classes Grid -->
    <div class="row g-4">
        @forelse($classes as $classe)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-primary shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">{{ $classe->niveau }}{{ $classe->classe }}</h5>
                            <span class="badge bg-light text-primary">
                                {{ $classe->students_count }} élèves
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row text-center mb-3">
                            <div class="col-4">
                                <div class="text-primary">
                                    <i class="fas fa-file-alt fa-2x"></i>
                                    <div class="small mt-1">{{ $classe->documents_count ?? 0 }} docs</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="text-success">
                                    <i class="fas fa-clipboard-list fa-2x"></i>
                                    <div class="small mt-1">{{ $classe->notes_count ?? 0 }} notes</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="text-info">
                                    <i class="fas fa-users fa-2x"></i>
                                    <div class="small mt-1">{{ $classe->students_count }} élèves</div>
                                </div>
                            </div>
                        </div>
                        
                        <a href="{{ route('enseignant.classes.show', ['niveau' => $classe->niveau, 'classe' => $classe->classe]) }}" 
                           class="btn btn-primary w-100">
                            <i class="fas fa-arrow-right"></i> Gérer cette classe
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-chalkboard-teacher fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Aucune classe assignée</h4>
                        <p class="text-muted">Contactez l'administrateur pour vous assigner des classes.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Quick Stats -->
    @if(count($classes) > 0)
        <div class="row mt-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Statistiques Générales</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="border-end">
                                    <h3 class="text-primary mb-0">{{ $stats['total_classes'] }}</h3>
                                    <small class="text-muted">Classes</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border-end">
                                    <h3 class="text-success mb-0">{{ $stats['total_students'] }}</h3>
                                    <small class="text-muted">Élèves</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border-end">
                                    <h3 class="text-info mb-0">{{ $stats['total_documents'] }}</h3>
                                    <small class="text-muted">Documents</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <h3 class="text-warning mb-0">{{ $stats['total_notes'] }}</h3>
                                <small class="text-muted">Notes</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
