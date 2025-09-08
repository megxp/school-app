{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mon application')</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom Theme -->
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <!-- Form Styles -->
    <link href="{{ asset('css/forms.css') }}" rel="stylesheet">
    @stack('styles')
    <style>
        .sidebar {
            position: fixed;
            top: 0;
            left: -280px;
            width: 280px;
            height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: left 0.3s ease;
            z-index: 1050;
            overflow-y: auto;
        }
        
        .sidebar.show {
            left: 0;
        }
        
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .sidebar-overlay.show {
            opacity: 1;
            visibility: visible;
        }
        
        .sidebar-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-nav {
            padding: 1rem 0;
        }
        
        .sidebar-nav .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.75rem 1.5rem;
            border: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }
        
        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
        
        .sidebar-nav .nav-link i {
            width: 20px;
            margin-right: 0.75rem;
        }
        
        .sidebar-section {
            margin: 1rem 0;
        }
        
        .sidebar-section-title {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0.5rem 1.5rem;
            margin-bottom: 0.5rem;
        }
        
        .hamburger-btn {
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            padding: 0.5rem;
            border-radius: 0.375rem;
            transition: background-color 0.3s ease;
        }
        
        .hamburger-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .role-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
        }
        
        .role-admin { background: #dc3545; }
        .role-enseignant { background: #198754; }
        .role-eleve { background: #0d6efd; }
        
        .niveau-badge {
            background: #6f42c1;
            color: white;
            font-size: 0.7rem;
            padding: 0.2rem 0.4rem;
            border-radius: 0.25rem;
        }
        
        @media (max-width: 768px) {
            .container {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    @auth
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="text-white mb-1">
                            <i class="fas fa-graduation-cap"></i> School App
                        </h5>
                        <small class="text-white-50">
                            @if(auth()->user()->isAdmin())
                                Administration
                            @elseif(auth()->user()->isEnseignant())
                                Enseignant
                            @else
                                Élève
                            @endif
                        </small>
                    </div>
                    <button class="hamburger-btn" id="closeSidebar">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                @if(auth()->user()->isAdmin())
                    <div class="sidebar-section">
                        <div class="sidebar-section-title">Gestion</div>
                        <a href="{{ route('admin.users.index') }}" class="nav-link">
                            <i class="fas fa-users"></i> Utilisateurs
                        </a>
                        <a href="{{ route('admin.matieres.index') }}" class="nav-link">
                            <i class="fas fa-chalkboard-teacher"></i> Matières & Professeurs
                        </a>
                        <a href="{{ route('admin.cours.index') }}" class="nav-link">
                            <i class="fas fa-file-alt"></i> Fichiers Cours
                        </a>
                    </div>
                    
                    <div class="sidebar-section">
                        <div class="sidebar-section-title">Finances</div>
                        <a href="{{ route('admin.frais.index') }}" class="nav-link">
                            <i class="fas fa-money-bill"></i> Frais Scolaires
                        </a>
                        <a href="{{ route('admin.paiements.index') }}" class="nav-link">
                            <i class="fas fa-credit-card"></i> Paiements
                        </a>
                        <a href="{{ route('admin.paiements.suivi-classe') }}" class="nav-link">
                            <i class="fas fa-users"></i> Suivi par Classe
                        </a>
                        <a href="{{ route('admin.paiements.suivi-eleve') }}" class="nav-link">
                            <i class="fas fa-user"></i> Suivi par Élève
                        </a>
                    </div>
                    
                    <div class="sidebar-section">
                        <div class="sidebar-section-title">Rapports</div>
                        <a href="{{ route('admin.paiements.statistiques') }}" class="nav-link">
                            <i class="fas fa-chart-bar"></i> Statistiques
                        </a>
                    </div>
                @elseif(Auth::user()->role === 'enseignant')
                    <div class="sidebar-section">
                        <div class="sidebar-section-title">Gestion des Classes</div>
                        <a href="{{ route('dashboard') }}" class="nav-link">
                            <i class="fas fa-tachometer-alt"></i> Tableau de bord
                        </a>
                        <a href="{{ route('enseignant.classes.index') }}" class="nav-link">
                            <i class="fas fa-users"></i> Mes Classes
                        </a>
                    </div>
                    
                    <div class="sidebar-section">
                        <div class="sidebar-section-title">Documents</div>
                        <a href="{{ route('enseignant.cours.index') }}" class="nav-link">
                            <i class="fas fa-file-alt"></i> Mes Documents
                        </a>
                        <a href="{{ route('enseignant.cours.create') }}" class="nav-link">
                            <i class="fas fa-plus"></i> Ajouter Document
                        </a>
                    </div>
                @else
                    <div class="sidebar-section">
                        <div class="sidebar-section-title">Mon Espace</div>
                        <a href="{{ route('dashboard') }}" class="nav-link">
                            <i class="fas fa-tachometer-alt"></i> Tableau de bord
                        </a>
                        <a href="{{ route('student.notes.index') }}" class="nav-link">
                            <i class="fas fa-clipboard-list"></i> Mes Notes
                        </a>
                        <a href="{{ route('student.cours.index') }}" class="nav-link">
                            <i class="fas fa-file-alt"></i> Documents
                        </a>
                        <a href="{{ route('student.bulletins.index') }}" class="nav-link">
                            <i class="fas fa-graduation-cap"></i> Mes Bulletins
                        </a>
                    </div>
                @endif
            </nav>
        </div>
    @endauth

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3">
        <div class="container">
            @auth
                <button class="hamburger-btn me-3" id="toggleSidebar">
                    <i class="fas fa-bars"></i>
                </button>
            @endauth
            
            <a href="{{ route('dashboard') }}" class="navbar-brand">
                <i class="fas fa-graduation-cap"></i> School App
            </a>
            
            <div class="ms-auto">
                @auth
                    <div class="dropdown">
                        <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> {{ auth()->user()->name }}
                            <span class="role-badge role-{{ auth()->user()->role }} ms-2">
                                {{ ucfirst(auth()->user()->role) }}
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="fas fa-user-cog"></i> Mon Profil
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('password.change.form') }}">
                                <i class="fas fa-key"></i> Changer mot de passe
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a class="btn btn-outline-light" href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt"></i> Connexion
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container">
        @include('layouts.alerts')
    </div>
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Notification Container -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div id="notification-toast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto" id="toast-title">Notification</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body" id="toast-message"></div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Dynamic Forms -->
    <script src="{{ asset('js/dynamic-forms.js') }}"></script>
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Show notification function
        function showNotification(title, message, type = 'info') {
            const toastEl = document.getElementById('notification-toast');
            const toastTitle = document.getElementById('toast-title');
            const toastMessage = document.getElementById('toast-message');
            
            // Set title and message
            toastTitle.textContent = title;
            toastMessage.textContent = message;
            
            // Set style based on type
            toastEl.className = 'toast';
            toastEl.classList.add(`bg-${type}`, 'text-white');
            
            // Show the toast
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
        }

        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
    @stack('scripts')
    
    @auth
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebarOverlay');
                const toggleBtn = document.getElementById('toggleSidebar');
                const closeBtn = document.getElementById('closeSidebar');
                
                function showSidebar() {
                    sidebar.classList.add('show');
                    overlay.classList.add('show');
                    document.body.style.overflow = 'hidden';
                }
                
                function hideSidebar() {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                    document.body.style.overflow = '';
                }
                
                if (toggleBtn) toggleBtn.addEventListener('click', showSidebar);
                if (closeBtn) closeBtn.addEventListener('click', hideSidebar);
                if (overlay) overlay.addEventListener('click', hideSidebar);
                
                // Close sidebar on escape key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && sidebar && sidebar.classList.contains('show')) {
                        hideSidebar();
                    }
                });
                
                // Highlight active menu item
                const currentPath = window.location.pathname;
                const navLinks = document.querySelectorAll('.sidebar-nav .nav-link');
                navLinks.forEach(link => {
                    if (link.getAttribute('href') === currentPath) {
                        link.classList.add('active');
                    }
                });
            });
        </script>
    @endauth
</body>
</html>
