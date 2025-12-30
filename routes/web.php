<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\NiveauController;
use App\Http\Controllers\Admin\ClasseController;
use App\Http\Controllers\Admin\MatiereController;
use App\Http\Controllers\Admin\DateExamController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Admin\AdminTeacherController;
use App\Http\Controllers\Admin\TeacherImportController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Nouvelle Route pour le Dashboard ======= ;) 

Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class,'index'])->middleware(['auth',])->name('dashboard');

// ===========================================




Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth','admin'])->group(function () {
    Route::resource('admin/niveaux', NiveauController::class)->middleware(['auth','admin']);
    Route::resource('admin/classes', ClasseController::class)->parameters([
    'classes' => 'classe'
]);
    Route::resource('admin/matieres', MatiereController::class);
    Route::resource('admin/dates', DateExamController::class);
});


Route::middleware(['auth'])->group(function(){
    Route::get('reservations/create', [ReservationController::class,'create'])->name('reservations.create');
    Route::post('reservations', [ReservationController::class,'store'])->name('reservations.store');
    Route::get('reservations/get-dates', [ReservationController::class,'getDatesForClasse']);
    
});

Route::middleware(['auth'])->group(function(){
    Route::get('reservations/mine', [ReservationController::class, 'myReservations'])->name('reservations.myReservations');
    Route::delete('reservations/{reservation}', [ReservationController::class,'destroy'])->name('reservations.destroy');
});


Route::middleware(['auth'])->group(function(){
    Route::get('admin/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('admin/reservations/export-excel', [ReservationController::class, 'exportExcel'])->name('reservations.exportExcel');
    Route::get('admin/reservations/export-pdf', [ReservationController::class, 'exportPDF'])->name('reservations.exportPDF');
});



/*

aJOUT DE DATE PAR NIVEAU ----- LES ROUTES PROTEGEES--

*/

// Groupe de routes admin
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {

    // Afficher le formulaire
    Route::get('dates-exams/create', [DateExamController::class, 'create'])
        ->name('dates-exams.create');

    // Enregistrer les dates
    Route::post('dates-exams', [DateExamController::class, 'store'])
        ->name('dates-exams.store');

    // Afficher les dates
    Route::get('dates-exams', [DateExamController::class, 'index'])->name('dates-exams.index');

    // Page pour éditer une date
    Route::get('dates-exams/{date}/edit', [DateExamController::class, 'edit'])
        ->name('dates-exams.edit');

    // Mettre à jour la date
    Route::put('dates-exams/{date}', [DateExamController::class, 'update'])
        ->name('dates-exams.update');

    // Supprimer une date
    Route::delete('dates-exams/{date}', [DateExamController::class, 'destroy'])
        ->name('dates-exams.destroy');


    Route::post('dates-exams/import', [DateExamController::class, 'import'])
    ->name('dates-exams.import');

    /// AJOUTER DES CLASSES AUX ENSEIGNANTS

    Route::get('/teachers/classes', [AdminTeacherController::class, 'index'])
        ->name('teachers.classes.show');

    Route::get('/teachers/{user}/classes', [AdminTeacherController::class, 'editClasses'])
        ->name('teachers.classes.edit');

    Route::post('/teachers/{user}/classes', [AdminTeacherController::class, 'updateClasses'])
        ->name('teachers.classes.update');

    // IMPORTATION DES CLASSES PAR EXCEL

    
    Route::post('classes/import', [ClasseController::class, 'import'])->name('classes.import');
    Route::post('matieres/import', [MatiereController::class, 'import'])->name('matieres.import');

    // IMPORTATION DES ENSEIGNANTS

    Route::get('teachers/import', [RegisteredUserController::class, 'import'])->name('teachers.import.form');
    Route::post('teachers/import', [TeacherImportController::class, 'store'])->name('teachers.import.form.store');

    // ROUTE VUE DEMANDES DE SUPPRESSION POUR ADMIN
    Route::get('/deletion-requests', [App\Http\Controllers\Admin\DeletionRequestController::class, 'index'])
        ->name('deletionRequests.index');

    // ROUTE SUPPRESSION COMPTE ENSEIGNANT (ADMIN)
    Route::delete(
        '/deletion-requests/{deletionRequest}',
        [App\Http\Controllers\Admin\DeletionRequestController::class, 'destroy']
    )->name('deletionRequests.destroy');

});



Route::get('reservations/get-dates', [App\Http\Controllers\ReservationController::class,'getDatesForClasse']);


Route::get('/admin/schema-pdf', [ReservationController::class, 'exportSchemaPDF']);

// MISE A JOUR MOT DE PASSE

Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
    ->name('profile.updatePassword')
    ->middleware('auth');

// ENVOI DEMANDE DE SUPPRESSION DU COMPTE (Enseignant)
Route::middleware(['auth'])->group(function() {
    Route::post('/profile/request-delete', [App\Http\Controllers\ProfileController::class, 'requestDelete'])
        ->name('profile.requestDelete');
});






require __DIR__.'/auth.php';
