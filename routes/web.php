<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Dashboard;
use App\Livewire\Students\StudentList;
use App\Livewire\Students\StudentForm;
use App\Livewire\Students\StudentShow;
use App\Livewire\Payments\PaymentCreate;
use App\Livewire\Finances\FinanceIndex;
use App\Livewire\Finances\ExpenseCreate;
use App\Livewire\Staff\StaffForm;
use App\Livewire\Staff\StaffList;
use App\Livewire\Staff\StaffShow;
use App\Http\Controllers\ReceiptController;
use App\Livewire\Settings\SettingsIndex;
use App\Livewire\Admin\AdminDashboard;

// Landing page — guests see marketing, auth users go to app
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('landing');
})->name('home');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/connexion', Login::class)->name('login');
    Route::get('/inscription', Register::class)->name('register');
});

Route::post('/deconnexion', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

// ═══════════════════════════════════════════════════
// App — tous les rôles (directeur, caissier, lecture)
// ═══════════════════════════════════════════════════
Route::middleware('auth')->group(function () {

    Route::get('/accueil', Dashboard::class)->name('dashboard');

    // Élèves — consultation accessible à tous
    Route::get('/eleves', StudentList::class)->name('students.index');

    // Langue
    Route::post('/langue', function (\Illuminate\Http\Request $request) {
        $request->validate(['locale' => 'required|in:fr,ar,wo']);
        auth()->user()->update(['locale' => $request->locale]);
        return back();
    })->name('locale.set');
});

// ═══════════════════════════════════════════════════
// Directeur + Caissier — écriture et finances
// IMPORTANT : routes statiques (/eleves/nouveau) AVANT
// les routes paramétrées (/eleves/{student}) pour éviter
// que le route model binding capte "nouveau" comme un ID.
// ═══════════════════════════════════════════════════
Route::middleware(['auth', 'role:directeur,caissier'])->group(function () {

    // Élèves — routes statiques d'abord
    Route::get('/eleves/nouveau', StudentForm::class)->name('students.create');

    // Paiements
    Route::get('/encaisser', PaymentCreate::class)->name('payments.create');
    Route::get('/encaisser/{student}', PaymentCreate::class)->name('payments.create.student')
        ->whereNumber('student');
    Route::get('/paiements/{payment}/recu', [ReceiptController::class, 'show'])->name('payments.receipt')
        ->whereNumber('payment');

    // Finances — lecture
    Route::get('/finances', FinanceIndex::class)->name('finances.index');
});

// ═══════════════════════════════════════════════════
// Routes paramétrées élèves — après les statiques
// ═══════════════════════════════════════════════════
Route::middleware('auth')->group(function () {

    // Contrainte ->whereNumber() : seuls les IDs numériques matchent,
    // "nouveau" ou "modifier" ne seront jamais capturés ici.
    Route::get('/eleves/{student}', StudentShow::class)->name('students.show')
        ->whereNumber('student');

    Route::middleware('role:directeur,caissier')->group(function () {
        Route::get('/eleves/{student}/modifier', StudentForm::class)->name('students.edit')
            ->whereNumber('student');
    });
});

// ═══════════════════════════════════════════════════
// Directeur uniquement — administration complète
// ═══════════════════════════════════════════════════
Route::middleware(['auth', 'role:directeur'])->group(function () {

    // Dépenses
    Route::get('/finances/depense', ExpenseCreate::class)->name('expenses.create');

    // Personnel & salaires — statiques avant paramétriques
    Route::get('/personnel', StaffList::class)->name('staff.index');
    Route::get('/personnel/nouveau', StaffForm::class)->name('staff.create');
    Route::get('/personnel/{staff}', StaffShow::class)->name('staff.show')
        ->whereNumber('staff');
    Route::get('/personnel/{staff}/modifier', StaffForm::class)->name('staff.edit')
        ->whereNumber('staff');

    // Paramètres
    Route::get('/parametres', SettingsIndex::class)->name('settings.index');
});

// ═══════════════════════════════════════════════════
// Super Admin — accès réservé à ADMIN_EMAIL dans .env
// ═══════════════════════════════════════════════════
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboard::class)->name('dashboard');
});
