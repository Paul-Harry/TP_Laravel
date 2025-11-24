<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CaissierController;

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

//Route::get('/', function () {
  //  return view('welcome');
//});


Route::get('/home', [ClientController::class, 'home']);
Route::get('/account', [ClientController::class, 'account']);
Route::get('/Astatement', [ClientController::class, 'Astatement']);
Route::get('/transfert', [ClientController::class, 'transfert']);
Route::get('/notice', [ClientController::class, 'notice']);
Route::get('/feeback', [ClientController::class, 'feeback']);
Route::get('/login', [ClientController::class, 'login']);

Route::get('/register', function () {
    return view('clients.register');
})->name('register');

Route::post('/register',[UserController::class, 'save_traitement'])->name('register');

Route::get('/login', function () {
    return view('clients.login');
})->name('login');

Route::controller(AuthController::class)->group(function(){

    Route::post('/login', 'authenticate')->name('loginAction');
});


// caissier routes
Route::prefix('caissier')->group(function () {
    Route::get('/home', [CaissierController::class, 'home'])->name('caissier.home');
    Route::get('/accounts', [CaissierController::class, 'accounts'])->name('caissier.accounts');
    Route::get('/addnew', [CaissierController::class, 'addNewAccount'])->name('caissier.addnew');
    Route::get('/feedback', [CaissierController::class, 'feedback'])->name('caissier.feedback');
    Route::delete('/accounts/{id}', [CaissierController::class, 'destroy'])->name('caissier.destroy');
    Route::post('/accounts', [CaissierController::class, 'save_account'])->name('accounts.save');
    Route::put('/accounts/{id}', [CaissierController::class, 'update_account'])->name('accounts.update');


});
