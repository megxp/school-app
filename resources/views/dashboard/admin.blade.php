<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-cogs"></i> Tableau de bord Administrateur</h1>
    <span class="role-badge role-admin">Administrateur</span>
</div>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Utilisateurs</h6>
                        <h3 class="mb-0">{{ $stats['users_count'] ?? 0 }}</h3>
                    </div>
                    <i class="fas fa-users fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Élèves</h6>
                        <h3 class="mb-0">{{ $stats['students_count'] ?? 0 }}</h3>
                    </div>
                    <i class="fas fa-user-graduate fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Enseignants</h6>
                        <h3 class="mb-0">{{ $stats['teachers_count'] ?? 0 }}</h3>
                    </div>
                    <i class="fas fa-chalkboard-teacher fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="card-title">Documents</h6>
                        <h3 class="mb-0">{{ $stats['documents_count'] ?? 0 }}</h3>
                    </div>
                    <i class="fas fa-file-alt fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-bolt"></i> Actions Rapides</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="{{ route('admin.users.create') }}" class="btn btn-primary w-100">
                            <i class="fas fa-user-plus"></i> Nouvel utilisateur
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.frais.create') }}" class="btn btn-success w-100">
                            <i class="fas fa-money-bill"></i> Nouveaux frais
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.paiements.index') }}" class="btn btn-info w-100">
                            <i class="fas fa-credit-card"></i> Voir paiements
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.paiements.statistiques') }}" class="btn btn-warning w-100">
                            <i class="fas fa-chart-bar"></i> Statistiques
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
