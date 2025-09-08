@extends('layouts.app')

@section('title', 'Gestion Classe ' . $niveau . $classe)

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1><i class="fas fa-users"></i> Classe {{ $niveau }}{{ $classe }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('enseignant.classes.index') }}">Mes Classes</a></li>
                    <li class="breadcrumb-item active">{{ $niveau }}{{ $classe }}</li>
                </ol>
            </nav>
        </div>
        <div>
            <span class="niveau-badge me-2">{{ $niveau }}{{ $classe }}</span>
            <span class="role-badge role-enseignant">Enseignant</span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Quick Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Élèves</h6>
                            <h3 class="mb-0">{{ count($students) }}</h3>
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
                            <h6 class="card-title">Documents</h6>
                            <h3 class="mb-0">{{ count($documents) }}</h3>
                        </div>
                        <i class="fas fa-file-alt fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Notes</h6>
                            <h3 class="mb-0">{{ count($notes) }}</h3>
                        </div>
                        <i class="fas fa-clipboard-list fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="card-title">Moyenne</h6>
                            <h3 class="mb-0">{{ number_format($average ?? 0, 1) }}/20</h3>
                        </div>
                        <i class="fas fa-chart-line fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs mb-4" id="classManagementTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="students-tab" data-bs-toggle="tab" data-bs-target="#students" type="button" role="tab">
                <i class="fas fa-users"></i> Liste des Élèves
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
    <div class="tab-content" id="classManagementTabContent">
        <!-- Students Tab -->
        <div class="tab-pane fade show active" id="students" role="tabpanel">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-users"></i> Liste des Élèves ({{ count($students) }})</h5>
                    <div class="d-flex gap-2">
                        <input type="text" class="form-control form-control-sm" id="studentSearch" placeholder="Rechercher un élève..." style="width: 200px;">
                        <button class="btn btn-success btn-sm" onclick="showAddGradeModal()">
                            <i class="fas fa-plus"></i> Ajouter Note
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th>Moyenne</th>
                                    <th>Dernière Note</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="studentsTableBody">
                                @forelse($students as $student)
                                    <tr data-student-name="{{ strtolower($student->name) }}">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle bg-primary text-white me-2">
                                                    {{ strtoupper(substr($student->name, 0, 1)) }}
                                                </div>
                                                <strong>{{ $student->name }}</strong>
                                            </div>
                                        </td>
                                        <td>{{ $student->email }}</td>
                                        <td>{{ $student->telephone ?: '-' }}</td>
                                        <td>
                                            @php
                                                $avg = $student->average ?? 0;
                                            @endphp
                                            <span class="badge bg-{{ $avg >= 10 ? 'success' : 'danger' }} fs-6">
                                                {{ number_format($avg, 1) }}/20
                                            </span>
                                        </td>
                                        <td>
                                            @if($student->latest_grade)
                                                <span class="badge bg-{{ $student->latest_grade >= 10 ? 'success' : 'warning' }}">
                                                    {{ $student->latest_grade }}/20
                                                </span>
                                                <small class="text-muted d-block">{{ $student->latest_grade_date }}</small>
                                            @else
                                                <span class="text-muted">Aucune note</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-success" onclick="addGradeForStudent({{ $student->id }}, '{{ $student->name }}')" title="Ajouter note">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                                <button class="btn btn-outline-primary" onclick="viewStudentDetails({{ $student->id }})" title="Voir détails">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-outline-info" onclick="viewStudentGrades({{ $student->id }})" title="Historique notes">
                                                    <i class="fas fa-history"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <i class="fas fa-users fa-2x text-muted mb-2"></i>
                                            <p class="text-muted">Aucun élève dans cette classe</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Documents Tab -->
        <div class="tab-pane fade" id="documents" role="tabpanel">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-file-alt"></i> Documents de Cours</h5>
                    <a href="{{ route('enseignant.cours.create') }}?niveau={{ $niveau }}&classe={{ $classe }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Ajouter Document
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse($documents as $document)
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card border-success h-100">
                                    <div class="card-body">
                                        <h6 class="card-title">{{ $document->titre }}</h6>
                                        <p class="card-text">
                                            <span class="badge bg-secondary mb-2">{{ $document->matiere }}</span><br>
                                            <small class="text-muted">
                                                <i class="fas fa-calendar"></i> {{ $document->date_publication ? $document->date_publication->format('d/m/Y') : 'Non définie' }}<br>
                                                <i class="fas fa-download"></i> {{ $document->nb_telechargements }} téléchargements<br>
                                                <i class="fas fa-file"></i> {{ $document->getFileSizeFormatted() }}
                                            </small>
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            @if($document->is_active)
                                                <span class="badge bg-success">Actif</span>
                                            @else
                                                <span class="badge bg-secondary">Inactif</span>
                                            @endif
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('enseignant.cours.show', $document->id) }}" class="btn btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('cours.edit', $document->id) }}" class="btn btn-outline-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button class="btn btn-outline-{{ $document->is_active ? 'secondary' : 'success' }}" 
                                                        onclick="toggleDocumentStatus({{ $document->id }})">
                                                    <i class="fas fa-{{ $document->is_active ? 'pause' : 'play' }}"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-center py-4">
                                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Aucun document pour cette classe</p>
                                    <a href="{{ route('enseignant.cours.create') }}?niveau={{ $niveau }}&classe={{ $classe }}" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> Ajouter le premier document
                                    </a>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Grades Tab -->
        <div class="tab-pane fade" id="grades" role="tabpanel">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-clipboard-list"></i> Gestion des Notes</h5>
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm" id="gradeSubjectFilter" style="width: auto;">
                            <option value="">Toutes les matières</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject }}">{{ $subject }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-success btn-sm" onclick="showAddGradeModal()">
                            <i class="fas fa-plus"></i> Nouvelle Note
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Notes groupées par matière et type d'évaluation -->
                    @if($notesBySubject && count($notesBySubject) > 0)
                        @foreach($notesBySubject as $matiere => $notesByType)
                            <div class="mb-4" data-subject="{{ $matiere }}">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="text-primary mb-0">
                                        <i class="fas fa-book"></i> {{ $matiere }}
                                    </h6>
                                    <div class="text-muted">
                                        <small>Moyenne générale: 
                                            @php
                                                // Calculer la moyenne de la classe pour cette matière
                                                $matiereId = \App\Models\Matiere::where('nom', $matiere)->first()?->id;
                                                $moyenneMatiere = 0;
                                                if ($matiereId) {
                                                    $notesMatiere = $notes->where('matiere.nom', $matiere);
                                                    if ($notesMatiere->count() > 0) {
                                                        $totalPoints = $notesMatiere->sum(function($note) {
                                                            return $note->note_on_20 * $note->coefficient;
                                                        });
                                                        $totalCoeff = $notesMatiere->sum('coefficient');
                                                        $moyenneMatiere = $totalCoeff > 0 ? $totalPoints / $totalCoeff : 0;
                                                    }
                                                }
                                            @endphp
                                            <span class="badge bg-{{ $moyenneMatiere >= 10 ? 'success' : 'warning' }}">
                                                {{ $moyenneMatiere ? number_format($moyenneMatiere, 2) : 'N/A' }}/20
                                            </span>
                                        </small>
                                    </div>
                                </div>
                                
                                @foreach($notesByType as $typeEvaluation => $notes)
                                    <div class="card mb-3">
                                        <div class="card-header py-2">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h6 class="mb-0 text-secondary">
                                                    <i class="fas fa-clipboard-check"></i> {{ $typeEvaluation }}
                                                </h6>
                                                <small class="text-muted">
                                                    {{ $notes->count() }} évaluation(s) - 
                                                    Moyenne: <span class="badge bg-info">{{ number_format($notes->avg('valeur'), 2) }}/20</span>
                                                </small>
                                            </div>
                                        </div>
                                        <div class="card-body py-2">
                                            <div class="table-responsive">
                                                <table class="table table-sm mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>Élève</th>
                                                            <th>Note</th>
                                                            <th>Coeff.</th>
                                                            <th>Note pondérée</th>
                                                            <th>Date</th>
                                                            <th>Commentaire</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($notes as $note)
                                                            <tr>
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="avatar-circle bg-primary text-white me-2">
                                                                            {{ substr($note->user->name, 0, 1) }}
                                                                        </div>
                                                                        {{ $note->user->name }}
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <span class="badge bg-{{ $note->valeur >= 10 ? 'success' : 'danger' }}">
                                                                        {{ $note->valeur }}/{{ $note->note_sur }}
                                                                    </span>
                                                                </td>
                                                                <td>{{ $note->coefficient }}</td>
                                                                <td>
                                                                    <span class="text-info fw-bold">
                                                                        {{ number_format($note->note_ponderee, 2) }}
                                                                    </span>
                                                                </td>
                                                                <td>
                                                                    <small>{{ $note->date_evaluation ? $note->date_evaluation->format('d/m/Y') : '-' }}</small>
                                                                </td>
                                                                <td>
                                                                    <small class="text-muted">
                                                                        {{ Str::limit($note->commentaire, 30) }}
                                                                    </small>
                                                                </td>
                                                                <td>
                                                                    <div class="btn-group" role="group">
                                                                        <button class="btn btn-sm btn-outline-primary" onclick="editGrade({{ $note->id }})" title="Modifier">
                                                                            <i class="fas fa-edit"></i>
                                                                        </button>
                                                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteGrade({{ $note->id }})" title="Supprimer">
                                                                            <i class="fas fa-trash"></i>
                                                                        </button>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucune note enregistrée</h5>
                            <p class="text-muted">Commencez par ajouter des notes à vos élèves</p>
                            <button class="btn btn-primary" onclick="showAddGradeModal()">
                                <i class="fas fa-plus"></i> Ajouter une note
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Grade Modal -->
<div class="modal fade" id="addGradeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajouter une Note</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addGradeForm" action="{{ route('enseignant.grades.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Élève</label>
                        <select class="form-select" name="student_id" id="gradeStudentSelect" required>
                            <option value="">Sélectionner un élève</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Matière</label>
                        <select class="form-select" name="matiere" required>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject }}">{{ $subject }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Note (/20)</label>
                                <input type="number" class="form-control" name="note" min="0" max="20" step="0.5" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Coefficient</label>
                                <input type="number" class="form-control" name="coefficient" min="1" max="5" value="1" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type d'évaluation</label>
                        <select class="form-select" name="type" required>
                            <option value="">Sélectionner le type</option>
                            <option value="DS1">DS1 (Devoir Surveillé 1)</option>
                            <option value="DS2">DS2 (Devoir Surveillé 2)</option>
                            <option value="DS3">DS3 (Devoir Surveillé 3)</option>
                            <option value="Interrogation">Interrogation</option>
                            <option value="Contrôle">Contrôle</option>
                            <option value="Examen">Examen</option>
                            <option value="Projet">Projet</option>
                            <option value="Oral">Oral</option>
                            <option value="TP">Travaux Pratiques</option>
                            <option value="Participation">Participation</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Commentaire (optionnel)</label>
                        <textarea class="form-control" name="commentaire" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 0.9rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Student search functionality
    const studentSearch = document.getElementById('studentSearch');
    if (studentSearch) {
        studentSearch.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#studentsTableBody tr[data-student-name]');
            
            rows.forEach(row => {
                const studentName = row.dataset.studentName;
                if (studentName.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // Grade subject filter
    const gradeSubjectFilter = document.getElementById('gradeSubjectFilter');
    if (gradeSubjectFilter) {
        gradeSubjectFilter.addEventListener('change', function() {
            const selectedSubject = this.value;
            const rows = document.querySelectorAll('#grades tbody tr[data-subject]');
            
            rows.forEach(row => {
                if (selectedSubject === '' || row.dataset.subject === selectedSubject) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});

function showAddGradeModal() {
    const modal = new bootstrap.Modal(document.getElementById('addGradeModal'));
    modal.show();
}

function addGradeForStudent(studentId, studentName) {
    const modal = new bootstrap.Modal(document.getElementById('addGradeModal'));
    const select = document.getElementById('gradeStudentSelect');
    select.value = studentId;
    modal.show();
}

function viewStudentDetails(studentId) {
    // Implementation for viewing student details
    alert('Affichage des détails de l\'élève #' + studentId);
}

function viewStudentGrades(studentId) {
    // Implementation for viewing student grade history
    alert('Historique des notes de l\'élève #' + studentId);
}

function toggleDocumentStatus(documentId) {
    // Implementation for toggling document status
    alert('Changement de statut du document #' + documentId);
}

function editGrade(gradeId) {
    // Implementation for editing grade
    alert('Édition de la note #' + gradeId);
}

function deleteGrade(gradeId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette note ?')) {
        // Implementation for deleting grade
        alert('Suppression de la note #' + gradeId);
    }
}

// Handle add grade form submission
document.getElementById('addGradeForm').addEventListener('submit', function(e) {
    // Let the form submit normally to the server
    // Remove preventDefault to allow normal form submission
});
</script>
@endsection
