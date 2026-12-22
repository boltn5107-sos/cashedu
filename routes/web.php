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
use App\Livewire\Staff\StaffList;
use App\Livewire\Staff\StaffShow;
use App\Http\Controllers\ReceiptController;
use App\Livewire\Settings\SettingsIndex;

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

// App (protégée)
Route::middleware('auth')->group(function () {

    Route::get('/accueil', Dashboard::class)->name('dashboard');

    // Élèves
    Route::get('/eleves', StudentList::class)->name('students.index');
    Route::get('/eleves/nouveau', StudentForm::class)->name('students.create');
    Route::get('/eleves/{student}', StudentShow::class)->name('students.show');
    Route::get('/eleves/{student}/modifier', StudentForm::class)->name('students.edit');

    // Paiements
    Route::get('/encaisser', PaymentCreate::class)->name('payments.create');
    Route::get('/encaisser/{student}', PaymentCreate::class)->name('payments.create.student');
    Route::get('/paiements/{payment}/recu', [ReceiptController::class, 'show'])->name('payments.receipt');

    // Finances
    Route::get('/finances', FinanceIndex::class)->name('finances.index');
    Route::get('/finances/depense', ExpenseCreate::class)->name('expenses.create');

    // Personnel
    Route::get('/personnel', StaffList::class)->name('staff.index');
    Route::get('/personnel/{staff}', StaffShow::class)->name('staff.show');

    // Paramètres
    Route::get('/parametres', SettingsIndex::class)->name('settings.index');

    // Langue
    Route::post('/langue', function (\Illuminate\Http\Request $request) {
        $request->validate(['locale' => 'required|in:fr,ar,wo']);
        auth()->user()->update(['locale' => $request->locale]);
        return back();
    })->name('locale.set');
});
