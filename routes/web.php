<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LendingsController;
use App\Http\Controllers\UserController;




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
    return view('index');
    })->name('home');


Route::prefix('inventaris')->middleware(['auth'])->group(function () { 
    Route::get('/', [InventarisController::class, 'index'])->name('inventaris.index');
});

Route::prefix('category')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('category.index');
    Route::get('/create', [CategoryController::class, 'create'])->name('category.create');
    Route::post('/', [CategoryController::class, 'store'])->name('category.store');
    route::get('/edit/{category}', [CategoryController::class, 'edit'])->name('category.edit');
    route::put('/{category}', [CategoryController::class, 'update'])->name('category.update');
});

Route::prefix('item')->middleware('auth')->group(function () {
    Route::get('/', [ItemController::class, 'index'])->name('item.index');
    Route::get('/create', [ItemController::class, 'create'])->name('item.create');
    Route::post('/', [ItemController::class, 'store'])->name('item.store');
    route::get('/edit/{item}', [ItemController::class, 'edit'])->name('item.edit');
    route::put('/{item}', [ItemController::class, 'update'])->name('item.update');
    Route::get('/export/excel', [ItemController::class, 'exportExcel'])->name('item.export');
    
});

Route::prefix('users')->middleware('auth')->group(function () {
    
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin', [UserController::class, 'index'])->name('users.index');
        Route::get('/authoperator', [UserController::class, 'authoperator'])->name('users.authoperator');
        Route::get('/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/', [UserController::class, 'store'])->name('users.store');
        Route::get('/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('/export/excel', [UserController::class, 'exportExcel'])->name('users.export');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::post('/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    });

    Route::get('/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/{user}', [UserController::class, 'update'])->name('users.update');

});

Route::prefix('lendings')->middleware(['auth', 'role:operator'])->group(function () {
    Route::get('/', [LendingsController::class, 'index'])->name('lendings.index');
    Route::get('/create', [LendingsController::class, 'create'])->name('lendings.create');
    Route::post('/', [LendingsController::class, 'store'])->name('lendings.store');
    Route::patch('/{lending}/return', [LendingsController::class, 'markAsReturned'])->name('lendings.return');
    Route::delete('/{lending}', [LendingsController::class, 'destroy'])->name('lendings.destroy');
    Route::get('/export/excel', [LendingsController::class, 'exportExcel'])->name('lendings.export');
    
});
Route::get('lendings/{lending}', [LendingsController::class, 'show'])->name('lendings.show');



Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');
