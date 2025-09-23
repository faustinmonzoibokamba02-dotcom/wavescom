<?php


use App\Http\Controllers\ContactController;

use App\Http\Controllers\DeveloppeurController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SolutionController;
use App\Http\Controllers\AproposController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//ROUTES SERVICES

    // Route::resources('services', ServiceController::class);
    Route::get('services', [ServiceController::class, 'index'])->name('services.index');


//ROUTES SOLUTIONS

    // Route::resources('solotions', SolutionController::class);
    Route::get('solutions/bulk-sms', [SolutionController::class, 'index'])->name('solutions.index');
    Route::get('solutions/revendeurs-sms',[SolutionController::class, 'revendeurs'])->name('solutions.revendeurs');
    Route::get('solutions/plateformes-sms',[SolutionController::class, 'plateforme_web'])->name('solutions.plateforme_web');
    //

//ROUTES DEVELOPPEURS

    // Route::resources('developpeurs', DeveloppeurController::class);
    Route::get('developpeurs/api-sms', [DeveloppeurController::class, 'api'])->name('developpeurs.api');
    Route::get('developpeurs/securite',[DeveloppeurController::class, 'securite'])->name('developpeurs.securite');
    //
//ROUTES A PROPOS

    // Route::resources('developpeurs', DeveloppeurController::class);
    Route::get('a-propos', [AproposController::class, 'index'])->name('apropos.index');
    Route::get('a-propos/article-waves', [AproposController::class, 'article'])->name('apropos.article');
    // Route::get('developpeurs/securite',[DeveloppeurController::class, 'securite'])->name('developpeurs.securite');
    //

//ROUTES CONTACTS

    // Route::resources('contacts', ContactController::class);
    Route::get('contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::POST('contacts/', [ContactController::class, 'store'])->name('contacts.store');
//


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
