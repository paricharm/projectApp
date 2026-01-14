<?php

use App\Http\Controllers\adminController;
use App\Http\Controllers\categoryController;
use App\Http\Controllers\frontendController;
use App\Http\Controllers\productController;
use App\Http\Controllers\subcategoryController;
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
// Making route for redirect to this route
Route::get('/',function(){
    return redirect('en/');
});
// Making for all frontend side usage
Route::prefix('en')->group(function(){
    Route::get('/',[frontendController::class,'show'])->name('home');
    Route::get('/Category/{id}/{name}',[frontendController::class,'category'])->name('category');
    Route::get('/{id}/{name}',[frontendController::class,'proinfo'])->name('about');
    Route::get('/search',[frontendController::class,'search'])->name('search');
    Route::post('/usercomment',[frontendController::class,'addcomment'])->name('addcomment');
});

// all admin routes 
Route::prefix('admin/')->group(function(){
    Route::get('login',[adminController::class,'show'])->name('login');
    Route::post('login',[adminController::class,'login'])->name('checkLogin');

    // adding login restricted and checking middleware
    Route::middleware(['adminLogin'])->group(function(){
        Route::get('dashboard/',[adminController::class,'dash'])->name('dashboard');
        // adding categories group routing for simplified only
        Route::prefix('categories')->group(function(){
            Route::view('/add','admin.categories.add')->name('add_category');
            Route::get('/',[categoryController::class,'cate'])->name('categories');
            Route::post('/add',[categoryController::class,'addcate'])->name('addcate');
            Route::get('/edit/{id}',[categoryController::class,'editCategory'])->name('editCategory');
            Route::post('/edit/{id}',[categoryController::class,'updateCategory'])->name('updateCategory');
            Route::get('/delete/{id}',[categoryController::class,'deleteCategory'])->name('deleteCategory');
        });
        // adding subcategories group routing for simplified only
        Route::prefix('subcategories')->group(function(){
            Route::get('/',[subcategoryController::class,'show'])->name('subcategories');
            Route::get('/add',[subcategoryController::class,'add'])->name('add_sub');
            Route::post('/add',[subcategoryController::class,'addsubcat'])->name('addsubcate');
            Route::get('/edit/{id}',[subcategoryController::class,'edit'])->name('editsub');
            Route::post('/edit/{id}',[subcategoryController::class,'update'])->name('updateSub');
            Route::get('/delete/{id}',[subcategoryController::class,'deleteSub'])->name('delete.sub');
        });
        // adding products group routing for simplified only
        Route::prefix('products')->group(function(){
            Route::get('/',[productController::class,'show'])->name('admin.product');
            Route::get('/add',[productController::class,'add'])->name('admin.add.product');
            Route::post('/add',[productController::class,'addproduct'])->name('admin.product.save');
            Route::get('/edit/{id}',[productController::class,'edit'])->name('admin.product.edit');
            Route::post('/edit/{id}',[productController::class,'update'])->name('admin.product.update');
            Route::get('/delete/{id}',[productController::class,'deletePro'])->name('admin.product.delete');
        });
        Route::get('logout',[adminController::class,'logout'])->name('logout');
    });
});
