@if(session('notification'))
    @php $notification = session('notification'); @endphp
    <div class="alert alert-{{ $notification['type'] }} alert-dismissible fade show" role="alert">
        <i class="fas fa-{{ $notification['icon'] ?? 'info-circle' }} me-2"></i>
        <strong>{{ $notification['title'] }}!</strong> {{ $notification['message'] }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
    </div>
@endif

{{-- Legacy session messages for backward compatibility --}}
@foreach(['success', 'error', 'warning', 'info'] as $type)
    @if(session()->has($type))
        @php
            $icons = [
                'success' => 'check-circle',
                'error' => 'exclamation-triangle',
                'warning' => 'exclamation-circle',
                'info' => 'info-circle'
            ];
            $titles = [
                'success' => 'Succès',
                'error' => 'Erreur',
                'warning' => 'Attention',
                'info' => 'Information'
            ];
        @endphp
        <div class="alert alert-{{ $type == 'error' ? 'danger' : $type }} alert-dismissible fade show" role="alert">
            <i class="fas fa-{{ $icons[$type] ?? 'info-circle' }} me-2"></i>
            <strong>{{ $titles[$type] }}!</strong> {{ session($type) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif
@endforeach

{{-- Display any validation errors --}}
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Erreur de validation!</strong> Veuillez corriger les erreurs ci-dessous.
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
    </div>
@endif

<style>
.alert {
    border: none;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 1rem;
}

.alert-success {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    border-left: 4px solid #28a745;
}

.alert-danger {
    background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
    border-left: 4px solid #dc3545;
}

.alert-warning {
    background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
    border-left: 4px solid #ffc107;
}

.alert-info {
    background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
    border-left: 4px solid #17a2b8;
}

.alert i {
    font-size: 1.1em;
}

.alert .btn-close {
    padding: 0.5rem;
}

@media (max-width: 768px) {
    .alert {
        font-size: 0.9rem;
        padding: 0.75rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert:not(.alert-danger)');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});
</script>
