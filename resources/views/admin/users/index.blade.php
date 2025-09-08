@extends('layouts.app')

@section('title', 'Gestion des utilisateurs')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-users"></i> Gestion des utilisateurs</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Rechercher</label>
                    <input type="text" class="form-control" id="searchInput" placeholder="Nom ou email...">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Rôle</label>
                    <select class="form-select" id="roleFilter">
                        <option value="">Tous</option>
                        <option value="admin">Admin</option>
                        <option value="enseignant">Enseignant</option>
                        <option value="eleve">Élève</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Niveau</label>
                    <select class="form-select" id="niveauFilter">
                        <option value="">Tous</option>
                        <option value="6ème">6ème</option>
                        <option value="5ème">5ème</option>
                        <option value="4ème">4ème</option>
                        <option value="3ème">3ème</option>
                        <option value="2nde">2nde</option>
                        <option value="1ère">1ère</option>
                        <option value="Tle">Tle</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Statut mot de passe</label>
                    <select class="form-select" id="passwordFilter">
                        <option value="">Tous</option>
                        <option value="changed">Modifié</option>
                        <option value="default">À changer</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-secondary" id="clearFilters">
                            <i class="fas fa-times"></i> Effacer
                        </button>
                        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                            <i class="fas fa-user-plus"></i> Nouvel utilisateur
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Liste des utilisateurs</h5>
            <span class="badge bg-primary" id="userCount">{{ count($users) }} utilisateur(s)</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Classe</th>
                            <th>Téléphone</th>
                            <th>Mot de passe</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>
                                    <strong>{{ $user->name }}</strong>
                                    @if($user->mustChangePassword())
                                        <span class="badge bg-warning text-dark ms-1">Nouveau</span>
                                    @endif
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="role-badge role-{{ $user->role }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    @if($user->niveau && $user->classe)
                                        <span class="niveau-badge">{{ $user->niveau }}{{ $user->classe }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $user->telephone ?: '-' }}</td>
                                <td>
                                    @if($user->mustChangePassword())
                                        <span class="text-warning">
                                            <i class="fas fa-exclamation-triangle"></i> À changer
                                        </span>
                                    @else
                                        <span class="text-success">
                                            <i class="fas fa-check"></i> Modifié
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-outline-primary" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-warning" 
                                                onclick="confirmResetPassword({{ $user->id }}, '{{ $user->name }}')" 
                                                title="Réinitialiser mot de passe">
                                            <i class="fas fa-key"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" 
                                                onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')" 
                                                title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Aucun utilisateur trouvé</p>
                                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                                        <i class="fas fa-user-plus"></i> Créer le premier utilisateur
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour au tableau de bord
        </a>
    </div>
</div>

<!-- Confirmation Modals -->
<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalTitle">Confirmation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="confirmModalBody">
                <!-- Content will be set by JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="confirmModalAction">Confirmer</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const roleFilter = document.getElementById('roleFilter');
    const niveauFilter = document.getElementById('niveauFilter');
    const passwordFilter = document.getElementById('passwordFilter');
    const clearFilters = document.getElementById('clearFilters');
    const userCount = document.getElementById('userCount');
    const tableRows = document.querySelectorAll('tbody tr:not(.empty-row)');
    
    function filterUsers() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedRole = roleFilter.value;
        const selectedNiveau = niveauFilter.value;
        const selectedPassword = passwordFilter.value;
        
        let visibleCount = 0;
        
        tableRows.forEach(row => {
            const name = row.cells[0].textContent.toLowerCase();
            const email = row.cells[1].textContent.toLowerCase();
            const role = row.cells[2].textContent.toLowerCase().trim();
            const classe = row.cells[3].textContent.trim();
            const passwordStatus = row.cells[5].textContent.includes('À changer') ? 'default' : 'changed';
            
            let visible = true;
            
            // Search filter
            if (searchTerm && !name.includes(searchTerm) && !email.includes(searchTerm)) {
                visible = false;
            }
            
            // Role filter
            if (selectedRole && !role.includes(selectedRole)) {
                visible = false;
            }
            
            // Niveau filter
            if (selectedNiveau && !classe.includes(selectedNiveau)) {
                visible = false;
            }
            
            // Password filter
            if (selectedPassword && passwordStatus !== selectedPassword) {
                visible = false;
            }
            
            row.style.display = visible ? '' : 'none';
            if (visible) visibleCount++;
        });
        
        userCount.textContent = `${visibleCount} utilisateur(s)`;
    }
    
    // Event listeners
    searchInput.addEventListener('input', filterUsers);
    roleFilter.addEventListener('change', filterUsers);
    niveauFilter.addEventListener('change', filterUsers);
    passwordFilter.addEventListener('change', filterUsers);
    
    clearFilters.addEventListener('click', function() {
        searchInput.value = '';
        roleFilter.value = '';
        niveauFilter.value = '';
        passwordFilter.value = '';
        filterUsers();
    });
});

function confirmResetPassword(userId, userName) {
    const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
    document.getElementById('confirmModalTitle').textContent = 'Réinitialiser le mot de passe';
    document.getElementById('confirmModalBody').innerHTML = `
        <p>Êtes-vous sûr de vouloir réinitialiser le mot de passe de <strong>${userName}</strong> ?</p>
        <p class="text-warning"><i class="fas fa-exclamation-triangle"></i> Un nouveau mot de passe par défaut sera généré.</p>
    `;
    
    const confirmBtn = document.getElementById('confirmModalAction');
    confirmBtn.textContent = 'Réinitialiser';
    confirmBtn.className = 'btn btn-warning';
    
    confirmBtn.onclick = function() {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/users/${userId}/reset-password`;
        form.innerHTML = '<input type="hidden" name="_token" value="{{ csrf_token() }}">';
        document.body.appendChild(form);
        form.submit();
    };
    
    modal.show();
}

function confirmDelete(userId, userName) {
    const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
    document.getElementById('confirmModalTitle').textContent = 'Supprimer l\'utilisateur';
    document.getElementById('confirmModalBody').innerHTML = `
        <p>Êtes-vous sûr de vouloir supprimer <strong>${userName}</strong> ?</p>
        <p class="text-danger"><i class="fas fa-exclamation-triangle"></i> Cette action est irréversible.</p>
    `;
    
    const confirmBtn = document.getElementById('confirmModalAction');
    confirmBtn.textContent = 'Supprimer';
    confirmBtn.className = 'btn btn-danger';
    
    confirmBtn.onclick = function() {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/users/${userId}`;
        form.innerHTML = `
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="_method" value="DELETE">
        `;
        document.body.appendChild(form);
        form.submit();
    };
    
    modal.show();
}
</script>
@endsection
