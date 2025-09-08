<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-chalkboard-teacher"></i> Tableau de bord Enseignant</h1>
    <span class="role-badge role-enseignant">Enseignant</span>
</div>

<!-- Navigation Tabs -->
<ul class="nav nav-tabs mb-4" id="teacherTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">
            <i class="fas fa-tachometer-alt"></i> Vue d'ensemble
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="classes-tab" data-bs-toggle="tab" data-bs-target="#classes" type="button" role="tab">
            <i class="fas fa-users"></i> Mes Classes
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="documents-tab" data-bs-toggle="tab" data-bs-target="#documents" type="button" role="tab">
            <i class="fas fa-file-alt"></i> Documents
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="grades-tab" data-bs-toggle="tab" data-bs-target="#grades" type="button" role="tab">
            <i class="fas fa-clipboard-list"></i> Notes
        </button>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content" id="teacherTabContent">
    <!-- Overview Tab -->
    <div class="tab-pane fade show active" id="overview" role="tabpanel">
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Mes Classes</h6>
                                <h3 class="mb-0">{{ $stats['classes_count'] ?? 0 }}</h3>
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
                                <h6 class="card-title">Élèves Total</h6>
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
                                <h6 class="card-title">Documents</h6>
                                <h3 class="mb-0">{{ $stats['documents_count'] ?? 0 }}</h3>
                            </div>
                            <i class="fas fa-file-alt fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Matières</h6>
                                <h3 class="mb-0">{{ $stats['subjects_count'] ?? 0 }}</h3>
                            </div>
                            <i class="fas fa-book fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-bolt"></i> Actions Rapides</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <a href="{{ route('enseignant.cours.create') }}" class="btn btn-primary w-100">
                                    <i class="fas fa-plus"></i> Ajouter un document
                                </a>
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-success w-100" onclick="showGradeModal()">
                                    <i class="fas fa-plus"></i> Ajouter une note
                                </button>
                            </div>
                            <div class="col-md-4">
                                <a href="{{ route('enseignant.cours.index') }}" class="btn btn-info w-100">
                                    <i class="fas fa-eye"></i> Voir mes documents
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Classes Tab -->
    <div class="tab-pane fade" id="classes" role="tabpanel">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-users"></i> Gestion des Classes</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @forelse($classes ?? [] as $classe)
                        <div class="col-md-6 mb-3">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0">{{ $classe->niveau }}{{ $classe->classe }}</h6>
                                </div>
                                <div class="card-body">
                                    <p class="card-text">
                                        <strong>{{ $classe->students_count ?? 0 }}</strong> élèves
                                    </p>
                                    <div class="btn-group w-100" role="group">
                                        <button class="btn btn-outline-primary btn-sm" onclick="showStudentsList('{{ $classe->niveau }}{{ $classe->classe }}')">
                                            <i class="fas fa-list"></i> Élèves
                                        </button>
                                        <button class="btn btn-outline-success btn-sm" onclick="showGradesForClass('{{ $classe->niveau }}{{ $classe->classe }}')">
                                            <i class="fas fa-clipboard-list"></i> Notes
                                        </button>
                                        <a href="{{ route('enseignant.cours.create') }}?classe={{ $classe->niveau }}{{ $classe->classe }}" class="btn btn-outline-info btn-sm">
                                            <i class="fas fa-upload"></i> Documents
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-center py-4">
                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucune classe assignée pour le moment.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    
    <!-- Documents Tab -->
    <div class="tab-pane fade" id="documents" role="tabpanel">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-file-alt"></i> Mes Documents</h5>
                <a href="{{ route('enseignant.cours.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Nouveau document
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Matière</th>
                                <th>Classe</th>
                                <th>Téléchargements</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($documents ?? [] as $document)
                                <tr>
                                    <td>{{ $document->titre }}</td>
                                    <td><span class="badge bg-secondary">{{ $document->matiere }}</span></td>
                                    <td><span class="niveau-badge">{{ $document->niveau }}{{ $document->classe }}</span></td>
                                    <td>{{ $document->nb_telechargements }}</td>
                                    <td>
                                        @if($document->is_active)
                                            <span class="badge bg-success">Actif</span>
                                        @else
                                            <span class="badge bg-secondary">Inactif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('enseignant.cours.show', $document->id) }}" class="btn btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('cours.edit', $document->id) }}" class="btn btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="fas fa-file-alt fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">Aucun document uploadé</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Grades Tab -->
    <div class="tab-pane fade" id="grades" role="tabpanel">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-clipboard-list"></i> Gestion des Notes</h5>
                <button class="btn btn-success btn-sm" onclick="showGradeModal()">
                    <i class="fas fa-plus"></i> Ajouter une note
                </button>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <select class="form-select" id="gradeClassFilter">
                            <option value="">Toutes les classes</option>
                            @foreach($classes ?? [] as $classe)
                                <option value="{{ $classe->niveau }}{{ $classe->classe }}">{{ $classe->niveau }}{{ $classe->classe }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" id="gradeSubjectFilter">
                            <option value="">Toutes les matières</option>
                            @foreach($subjects ?? [] as $subject)
                                <option value="{{ $subject }}">{{ $subject }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Élève</th>
                                <th>Classe</th>
                                <th>Matière</th>
                                <th>Note</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($grades ?? [] as $grade)
                                <tr>
                                    <td>{{ $grade->student_name }}</td>
                                    <td><span class="niveau-badge">{{ $grade->classe }}</span></td>
                                    <td><span class="badge bg-secondary">{{ $grade->matiere }}</span></td>
                                    <td>
                                        <span class="badge bg-{{ $grade->note >= 10 ? 'success' : 'danger' }}">
                                            {{ $grade->note }}/20
                                        </span>
                                    </td>
                                    <td>{{ $grade->type }}</td>
                                    <td>{{ $grade->created_at ? $grade->created_at->format('d/m/Y') : '-' }}</td>
                                    <td>
                                        <button class="btn btn-outline-warning btn-sm" onclick="editGrade({{ $grade->id }})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-clipboard-list fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">Aucune note enregistrée</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showStudentsList(classe) {
    // Implementation for showing students list
    alert('Affichage de la liste des élèves de ' + classe);
}

function showGradesForClass(classe) {
    // Switch to grades tab and filter by class
    document.getElementById('grades-tab').click();
    document.getElementById('gradeClassFilter').value = classe;
}

function showGradeModal() {
    // Implementation for grade modal
    alert('Modal d\'ajout de note à implémenter');
}

function editGrade(gradeId) {
    // Implementation for editing grade
    alert('Édition de la note #' + gradeId);
}
</script>
