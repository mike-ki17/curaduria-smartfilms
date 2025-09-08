<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Curator\CuratorController;

Auth::routes();

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    
    // Rutas de Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/distribute-cortos', [AdminController::class, 'distributeCortos'])->name('distribute.cortos');
        Route::post('/cortos/{corto}/reassign', [AdminController::class, 'reassignCorto'])->name('cortos.reassign');
        Route::post('/cortos/bulk-reassign', [AdminController::class, 'bulkReassign'])->name('cortos.bulk_reassign');
        Route::get('/curator-workload', [AdminController::class, 'getCuratorWorkload'])->name('curator.workload');
        
        // Gestión de Cortos
        Route::resource('cortos', \App\Http\Controllers\Admin\CortoController::class);
        Route::post('/cortos/{corto}/assign', [\App\Http\Controllers\Admin\CortoController::class, 'assign'])->name('cortos.assign');
        Route::post('/cortos/bulk-assign', [\App\Http\Controllers\Admin\CortoController::class, 'bulkAssign'])->name('cortos.bulk_assign');
        Route::get('/statistics', [\App\Http\Controllers\Admin\CortoController::class, 'statistics'])->name('statistics');
        
        // Gestión de Categorías
        Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
        
        // Gestión de Subcategorías
        Route::resource('subcategories', \App\Http\Controllers\Admin\SubcategoryController::class);
    });
    
    // Rutas de Curator
    Route::middleware('role:curator')->prefix('curator')->name('curator.')->group(function () {
        Route::get('/dashboard', [CuratorController::class, 'dashboard'])->name('dashboard');
        Route::get('/cortos/{corto}/evaluate', [CuratorController::class, 'showCorto'])->name('cortos.evaluate');
        Route::post('/cortos/{corto}/save-evaluation', [CuratorController::class, 'saveEvaluation'])->name('cortos.save_evaluation');
    });
});