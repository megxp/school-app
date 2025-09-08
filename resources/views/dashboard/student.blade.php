<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-user-graduate"></i> Tableau de bord Élève</h1>
    <div>
        <span class="role-badge role-eleve">Élève</span>
        @if(auth()->user()->niveau && auth()->user()->classe)
            <span class="niveau-badge ms-2">{{ auth()->user()->niveau }}{{ auth()->user()->classe }}</span>
        @endif
    </div>
</div>

<!-- Navigation Tabs -->
<ul class="nav nav-tabs mb-4" id="studentTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">
            <i class="fas fa-tachometer-alt"></i> Vue d'ensemble
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="notes-tab" data-bs-toggle="tab" data-bs-target="#notes" type="button" role="tab">
            <i class="fas fa-clipboard-list"></i> Mes Notes
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="documents-tab" data-bs-toggle="tab" data-bs-target="#documents" type="button" role="tab">
            <i class="fas fa-file-alt"></i> Documents
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="payments-tab" data-bs-toggle="tab" data-bs-target="#payments" type="button" role="tab">
            <i class="fas fa-credit-card"></i> Paiements
        </button>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content" id="studentTabContent">
    <!-- Overview Tab -->
    <div class="tab-pane fade show active" id="overview" role="tabpanel">
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Moyenne Générale</h6>
                                <h3 class="mb-0">{{ number_format($stats['average_grade'] ?? 0, 1) }}/20</h3>
                            </div>
                            <i class="fas fa-chart-line fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Notes</h6>
                                <h3 class="mb-0">{{ $stats['notes_count'] ?? 0 }}</h3>
                            </div>
                            <i class="fas fa-clipboard-list fa-2x opacity-75"></i>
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
                <div class="card bg-{{ ($stats['payment_status'] ?? 'danger') === 'success' ? 'success' : 'warning' }} text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Paiements</h6>
                                <h3 class="mb-0">
                                    @if(($stats['payment_status'] ?? 'danger') === 'success')
                                        <i class="fas fa-check"></i>
                                    @else
                                        <i class="fas fa-exclamation-triangle"></i>
                                    @endif
                                </h3>
                            </div>
                            <i class="fas fa-credit-card fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-clock"></i> Dernières Notes</h5>
                    </div>
                    <div class="card-body">
                        @forelse($recent_notes ?? [] as $note)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <strong>{{ $note->matiere }}</strong>
                                    <small class="text-muted d-block">{{ $note->created_at ? $note->created_at->format('d/m/Y') : '-' }}</small>
                                </div>
                                <span class="badge bg-{{ $note->note >= 10 ? 'success' : 'danger' }}">
                                    {{ $note->note }}/20
                                </span>
                            </div>
                        @empty
                            <p class="text-muted text-center">Aucune note récente</p>
                        @endforelse
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-download"></i> Nouveaux Documents</h5>
                    </div>
                    <div class="card-body">
                        @forelse($recent_documents ?? [] as $document)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <strong>{{ $document->titre }}</strong>
                                    <small class="text-muted d-block">{{ $document->matiere }} - {{ $document->date_publication ? $document->date_publication->format('d/m/Y') : 'Non définie' }}</small>
                                </div>
                                <a href="{{ route('student.cours.download', $document->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                        @empty
                            <p class="text-muted text-center">Aucun nouveau document</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Notes Tab -->
    <div class="tab-pane fade" id="notes" role="tabpanel">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-clipboard-list"></i> Mes Notes</h5>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" id="noteSubjectFilter" style="width: auto;">
                        <option value="">Toutes les matières</option>
                        @foreach($subjects ?? [] as $subject)
                            <option value="{{ $subject }}">{{ $subject }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th><i class="fas fa-book me-1"></i>Matière</th>
                                <th><i class="fas fa-star me-1"></i>Note</th>
                                <th><i class="fas fa-tag me-1"></i>Type</th>
                                <th><i class="fas fa-weight-hanging me-1"></i>Coeff.</th>
                                <th><i class="fas fa-calendar me-1"></i>Date</th>
                                <th><i class="fas fa-comment me-1"></i>Commentaire</th>
                            </tr>
                        </thead>
                        <tbody id="notesTableBody">
                            @forelse($notes ?? [] as $note)
                                <tr data-subject="{{ $note->matiere }}" class="align-middle">
                                    <td>
                                        <span class="badge bg-primary rounded-pill">{{ $note->matiere }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $note->note >= 16 ? 'success' : ($note->note >= 14 ? 'info' : ($note->note >= 12 ? 'warning' : ($note->note >= 10 ? 'secondary' : 'danger'))) }} fs-6 px-3 py-2">
                                            {{ number_format($note->note, 2) }}/20
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-outline-secondary">{{ $note->type_evaluation ?? 'Évaluation' }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="fw-bold">{{ $note->coefficient ?? 1 }}</span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $note->created_at ? $note->created_at->format('d/m/Y') : '-' }}
                                        </small>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ Str::limit($note->commentaire ?? 'Aucun commentaire', 50) }}
                                        </small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="d-flex flex-column align-items-center">
                                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">Aucune note disponible</h5>
                                            <p class="text-muted mb-0">Vos notes apparaîtront ici une fois saisies par vos enseignants</p>
                                        </div>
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
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" id="docSubjectFilter" style="width: auto;">
                        <option value="">Toutes les matières</option>
                        @foreach($subjects ?? [] as $subject)
                            <option value="{{ $subject }}">{{ $subject }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="card-body">
                <div class="row" id="documentsGrid">
                    @forelse($documents ?? [] as $document)
                        <div class="col-md-6 col-lg-4 mb-3 document-card" data-subject="{{ $document->matiere }}">
                            <div class="card h-100 border-primary">
                                <div class="card-body">
                                    <h6 class="card-title">{{ $document->titre }}</h6>
                                    <p class="card-text">
                                        <span class="badge bg-secondary mb-2">{{ $document->matiere }}</span><br>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar"></i> {{ $document->date_publication ? $document->date_publication->format('d/m/Y') : 'Non définie' }}<br>
                                            <i class="fas fa-file"></i> {{ $document->getFileSizeFormatted() }}<br>
                                            <i class="fas fa-download"></i> {{ $document->nb_telechargements }} téléchargements
                                        </small>
                                    </p>
                                </div>
                                <div class="card-footer">
                                    <a href="{{ route('student.cours.download', $document->id) }}" class="btn btn-primary btn-sm w-100">
                                        <i class="fas fa-download"></i> Télécharger
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-center py-4">
                                <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucun document disponible pour votre classe</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    
    <!-- Payments Tab -->
    <div class="tab-pane fade" id="payments" role="tabpanel">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-credit-card"></i> Mes Paiements</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th><i class="fas fa-file-invoice me-1"></i>Frais</th>
                                <th><i class="fas fa-money-bill-wave me-1"></i>Montant</th>
                                <th><i class="fas fa-info-circle me-1"></i>Statut</th>
                                <th><i class="fas fa-calendar-alt me-1"></i>Échéance</th>
                                <th><i class="fas fa-calendar-check me-1"></i>Paiement</th>
                                <th><i class="fas fa-cog me-1"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments ?? [] as $payment)
                                <tr class="align-middle">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-graduation-cap text-primary me-2"></i>
                                            <span class="fw-medium">{{ $payment->frais_scolarite->description ?? 'Frais scolaire' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-success fs-6">
                                            {{ number_format($payment->montant, 0, ',', ' ') }} FCFA
                                        </span>
                                    </td>
                                    <td>
                                        @if($payment->statut === 'paye')
                                            <span class="badge bg-success px-3 py-2">
                                                <i class="fas fa-check me-1"></i>Payé
                                            </span>
                                        @elseif($payment->statut === 'en_retard')
                                            <span class="badge bg-danger px-3 py-2">
                                                <i class="fas fa-exclamation-triangle me-1"></i>En retard
                                            </span>
                                        @else
                                            <span class="badge bg-warning px-3 py-2">
                                                <i class="fas fa-clock me-1"></i>En attente
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $payment->date_echeance ? $payment->date_echeance->format('d/m/Y') : '-' }}
                                        </small>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $payment->date_paiement ? $payment->date_paiement->format('d/m/Y') : '-' }}
                                        </small>
                                    </td>
                                    <td>
                                        @if($payment->statut === 'paye' && $payment->recu)
                                            <a href="{{ route('student.payment.receipt', $payment->id) }}" 
                                               class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-receipt me-1"></i>Reçu
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="d-flex flex-column align-items-center">
                                            <i class="fas fa-credit-card fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">Aucun paiement enregistré</h5>
                                            <p class="text-muted mb-0">Vos frais de scolarité apparaîtront ici</p>
                                        </div>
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
document.addEventListener('DOMContentLoaded', function() {
    // Filter notes by subject
    const noteSubjectFilter = document.getElementById('noteSubjectFilter');
    if (noteSubjectFilter) {
        noteSubjectFilter.addEventListener('change', function() {
            const selectedSubject = this.value;
            const rows = document.querySelectorAll('#notesTableBody tr[data-subject]');
            
            rows.forEach(row => {
                if (selectedSubject === '' || row.dataset.subject === selectedSubject) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
    
    // Filter documents by subject
    const docSubjectFilter = document.getElementById('docSubjectFilter');
    if (docSubjectFilter) {
        docSubjectFilter.addEventListener('change', function() {
            const selectedSubject = this.value;
            const cards = document.querySelectorAll('.document-card');
            
            cards.forEach(card => {
                if (selectedSubject === '' || card.dataset.subject === selectedSubject) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
});
</script>
