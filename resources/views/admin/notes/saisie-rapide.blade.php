@extends('base')

@section('title', 'Saisie rapide des notes')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-bolt"></i> Saisie rapide des notes</h1>
        <a href="{{ route('admin.notes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Sélection de matière -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">1. Sélectionner la matière</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.notes.saisie-rapide') }}">
                <div class="row">
                    <div class="col-md-8">
                        <select name="matiere_id" class="form-select" onchange="this.form.submit()">
                            <option value="">Choisir une matière...</option>
                            @foreach($matieres->groupBy('niveau') as $niveau => $matieresNiveau)
                                <optgroup label="{{ $niveau }}">
                                    @foreach($matieresNiveau as $mat)
                                        <option value="{{ $mat->id }}" {{ request('matiere_id') == $mat->id ? 'selected' : '' }}>
                                            {{ $mat->nom }} ({{ $mat->code }})
                                            @if($mat->enseignant) - {{ $mat->enseignant->name }}@endif
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($matiere && $eleves->isNotEmpty())
        <!-- Formulaire de saisie -->
        <form action="{{ route('admin.notes.store-saisie-rapide') }}" method="POST">
            @csrf
            <input type="hidden" name="matiere_id" value="{{ $matiere->id }}">

            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">2. Informations de l'évaluation - {{ $matiere->nom }} ({{ $matiere->niveau }})</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="type_evaluation" class="form-label">Type d'évaluation <span class="text-danger">*</span></label>
                                <select name="type_evaluation" id="type_evaluation" class="form-select" required>
                                    <option value="">Choisir...</option>
                                    @foreach($typesEvaluation as $type)
                                        <option value="{{ $type }}" {{ old('type_evaluation') == $type ? 'selected' : '' }}>
                                            {{ ucfirst($type) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="date_evaluation" class="form-label">Date <span class="text-danger">*</span></label>
                                <input type="date" name="date_evaluation" id="date_evaluation" class="form-control" 
                                       value="{{ old('date_evaluation', date('Y-m-d')) }}" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="note_sur" class="form-label">Note sur <span class="text-danger">*</span></label>
                                <input type="number" name="note_sur" id="note_sur" class="form-control" 
                                       value="{{ old('note_sur', '20') }}" step="0.01" min="1" max="100" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="coefficient" class="form-label">Coefficient <span class="text-danger">*</span></label>
                                <input type="number" name="coefficient" id="coefficient" class="form-control" 
                                       value="{{ old('coefficient', '1') }}" step="0.1" min="0.1" max="10" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">3. Saisie des notes - {{ $eleves->count() }} élève(s)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Élève</th>
                                    <th>Classe</th>
                                    <th>Note <span class="text-danger">*</span></th>
                                    <th>Observation</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($eleves as $index => $eleve)
                                    <tr>
                                        <td>
                                            <strong>{{ $eleve->name }}</strong>
                                            <input type="hidden" name="notes[{{ $index }}][user_id]" value="{{ $eleve->id }}">
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $eleve->niveau }}{{ $eleve->classe }}</span>
                                        </td>
                                        <td>
                                            <input type="number" name="notes[{{ $index }}][valeur]" 
                                                   class="form-control" step="0.01" min="0" 
                                                   value="{{ old('notes.'.$index.'.valeur') }}" 
                                                   placeholder="0.00" required style="width: 100px;">
                                        </td>
                                        <td>
                                            <input type="text" name="notes[{{ $index }}][observation]" 
                                                   class="form-control" 
                                                   value="{{ old('notes.'.$index.'.observation') }}" 
                                                   placeholder="Observation optionnelle">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="{{ route('admin.notes.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Enregistrer toutes les notes
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-focus sur la première note
            const firstNoteInput = document.querySelector('input[name*="[valeur]"]');
            if (firstNoteInput) {
                firstNoteInput.focus();
            }

            // Validation en temps réel
            const noteSurInput = document.getElementById('note_sur');
            const noteInputs = document.querySelectorAll('input[name*="[valeur]"]');
            
            function validateNotes() {
                const maxNote = parseFloat(noteSurInput.value) || 20;
                noteInputs.forEach(input => {
                    input.setAttribute('max', maxNote);
                    if (parseFloat(input.value) > maxNote) {
                        input.setCustomValidity(`La note ne peut pas dépasser ${maxNote}`);
                    } else {
                        input.setCustomValidity('');
                    }
                });
            }

            noteSurInput.addEventListener('input', validateNotes);
            noteInputs.forEach(input => {
                input.addEventListener('input', validateNotes);
            });
        });
        </script>

    @elseif($matiere && $eleves->isEmpty())
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Aucun élève trouvé</strong> pour le niveau {{ $matiere->niveau }}.
            <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary ms-2">
                Créer des élèves
            </a>
        </div>
    @endif
</div>
@endsection
