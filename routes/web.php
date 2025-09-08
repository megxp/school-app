<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CoursController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\NotesController;
use App\Http\Controllers\MatieresController;
use App\Http\Controllers\ComptabiliteController;
use App\Http\Controllers\FraisScolariteController;
use App\Http\Controllers\BulletinController;
use App\Http\Controllers\EnseignantController;

/*
|--------------------------------------------------------------------------
| Routes Web
|--------------------------------------------------------------------------
*/

// Route d'accueil -> redirige vers login
Route::get('/', function () {
    return redirect()->route('login');
});

// ---------------------- AUTH ----------------------
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'doLogin'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---------------------- PASSWORD MANAGEMENT ----------------------
// Password reset (forgot password)
Route::get('/forgot-password', [PasswordController::class, 'showForgotForm'])->name('password.forgot');
Route::post('/forgot-password', [PasswordController::class, 'sendResetLink'])->name('password.forgot.send');
Route::get('/reset-password/{token}', [PasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordController::class, 'resetPassword'])->name('password.reset.update');

// Password change (authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::get('/change-password', [PasswordController::class, 'showChangeForm'])->name('password.change.form');
    Route::post('/change-password', [PasswordController::class, 'updatePassword'])->name('password.change.update');
});

// ---------------------- DASHBOARDS ----------------------
// Dashboard unique qui redirige selon le rôle
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Dashboard admin stats
Route::get('/admin/stats', [DashboardController::class, 'stats'])->name('admin.stats');

// ---------------------- ADMIN ----------------------
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Dashboard admin
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('users', UserController::class);
    Route::resource('cours', CoursController::class);
    Route::resource('paiements', PaiementController::class);
    Route::resource('matieres', MatieresController::class);
    Route::resource('frais', FraisScolariteController::class);
    Route::get('compta', [ComptabiliteController::class, 'index'])->name('compta.index');
    
    // Routes supplémentaires pour les utilisateurs
    Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    
    // Routes pour la gestion des notes
    Route::get('notes', [NotesController::class, 'adminIndex'])->name('notes.index');
    Route::get('notes/create', [NotesController::class, 'create'])->name('notes.create');
    Route::post('notes', [NotesController::class, 'store'])->name('notes.store');
    Route::get('notes/{note}', [NotesController::class, 'show'])->name('notes.show');
    Route::get('notes/{note}/edit', [NotesController::class, 'edit'])->name('notes.edit');
    Route::put('notes/{note}', [NotesController::class, 'update'])->name('notes.update');
    Route::delete('notes/{note}', [NotesController::class, 'destroy'])->name('notes.destroy');
    Route::get('notes/saisie-rapide', [NotesController::class, 'saisieRapide'])->name('notes.saisie-rapide');
    Route::post('notes/saisie-rapide', [NotesController::class, 'storeSaisieRapide'])->name('notes.store-saisie-rapide');
    
    // Routes pour les bulletins
    Route::get('bulletins', [BulletinController::class, 'index'])->name('bulletins.index');
    Route::post('bulletins/generer', [BulletinController::class, 'generer'])->name('bulletins.generer');
    Route::get('bulletins/{bulletin}', [BulletinController::class, 'show'])->name('bulletins.show');
    Route::get('bulletins/{bulletin}/edit', [BulletinController::class, 'edit'])->name('bulletins.edit');
    Route::put('bulletins/{bulletin}', [BulletinController::class, 'update'])->name('bulletins.update');
    Route::get('bulletins/{bulletin}/pdf', [BulletinController::class, 'downloadPdf'])->name('bulletins.pdf');
    
    // Routes pour la validation des bulletins
    Route::get('bulletins/validation', [BulletinController::class, 'indexValidation'])->name('bulletins.validation');
    Route::post('bulletins/{bulletin}/soumettre', [BulletinController::class, 'soumettrePourValidation'])->name('bulletins.soumettre');
    Route::post('bulletins/{bulletin}/valider', [BulletinController::class, 'valider'])->name('bulletins.valider');
    Route::post('bulletins/{bulletin}/verrouiller', [BulletinController::class, 'verrouiller'])->name('bulletins.verrouiller');
    
    // Routes supplémentaires pour les paiements
    Route::prefix('paiements')->group(function () {
        Route::get('suivi-classe', [PaiementController::class, 'suiviParClasse'])->name('paiements.suivi-classe');
        Route::get('suivi-eleve', [PaiementController::class, 'suiviParEleve'])->name('paiements.suivi-eleve');
        Route::get('statistiques', [PaiementController::class, 'statistiques'])->name('paiements.statistiques');
    });
    
    // Route pour activer/désactiver un frais
    Route::patch('frais/{frais}/toggle', [FraisScolariteController::class, 'toggle'])->name('frais.toggle');
});

// ---------------------- ENSEIGNANT ----------------------
// Routes pour les utilisateurs authentifiés
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Routes pour le profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    
    // Routes pour changer le mot de passe
    Route::get('/change-password', [PasswordController::class, 'showChangeForm'])->name('password.change.form');
    Route::post('/change-password', [PasswordController::class, 'changePassword'])->name('password.change');
    Route::post('cours', [CoursController::class, 'store'])->name('cours.store');
    Route::get('cours/{cour}', [CoursController::class, 'show'])->name('cours.show');
    Route::get('cours/{cour}/edit', [CoursController::class, 'edit'])->name('cours.edit');
    Route::put('cours/{cour}', [CoursController::class, 'update'])->name('cours.update');
    Route::delete('cours/{cour}', [CoursController::class, 'destroy'])->name('cours.destroy');
});

Route::prefix('enseignant')->name('enseignant.')->middleware(['auth'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Routes pour la gestion des classes
    Route::get('classes', [EnseignantController::class, 'classes'])->name('classes.index');
    Route::get('classes/{niveau}/{classe}', [EnseignantController::class, 'showClass'])->name('classes.show');
    
    // Routes pour la gestion des notes
    Route::post('grades', [EnseignantController::class, 'addGrade'])->name('grades.store');
    Route::put('grades/{grade}', [EnseignantController::class, 'updateGrade'])->name('grades.update');
    Route::delete('grades/{grade}', [EnseignantController::class, 'deleteGrade'])->name('grades.destroy');
    
    // Routes pour les cours
    Route::get('cours', [CoursController::class, 'index'])->name('cours.index');
    Route::get('cours/create', [CoursController::class, 'create'])->name('cours.create');
    Route::post('cours', [CoursController::class, 'store'])->name('cours.store');
    Route::get('cours/{cour}', [CoursController::class, 'show'])->name('cours.show');
    Route::get('cours/{cour}/edit', [CoursController::class, 'edit'])->name('cours.edit');
    Route::put('cours/{cour}', [CoursController::class, 'update'])->name('cours.update');
    Route::delete('cours/{cour}', [CoursController::class, 'destroy'])->name('cours.destroy');
    Route::patch('cours/{cour}/toggle-status', [CoursController::class, 'toggleStatus'])->name('cours.toggle-status');
    Route::get('cours/{cour}/download', [CoursController::class, 'download'])->name('cours.download');
});

// ---------------------- STUDENT ----------------------
Route::prefix('student')->name('student.')->middleware(['auth'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Notes routes for students
    Route::get('notes', [NotesController::class, 'index'])->name('notes.index');
    
    // Course routes for students
    Route::get('cours', [CoursController::class, 'studentIndex'])->name('cours.index');
    Route::get('cours/{cour}/download', [CoursController::class, 'download'])->name('cours.download');
    
    // Payment routes for students
    Route::get('payments/{payment}/receipt', [PaiementController::class, 'receipt'])->name('payment.receipt');
    
    // Bulletins routes for students
    Route::get('bulletins', [BulletinController::class, 'eleveIndex'])->name('bulletins.index');
    Route::get('bulletins/{bulletin}', [BulletinController::class, 'eleveShow'])->name('bulletins.show');
    Route::get('bulletins/{bulletin}/pdf', [BulletinController::class, 'eleveDownloadPdf'])->name('bulletins.pdf');
    
    // Cours routes for students
    Route::get('cours', [CoursController::class, 'index'])->name('cours.index');
    Route::get('cours/{cour}', [CoursController::class, 'show'])->name('cours.show');
    Route::get('cours/{cour}/download', [CoursController::class, 'download'])->name('cours.download');
});
