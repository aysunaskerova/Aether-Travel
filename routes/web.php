<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\Admin\PackageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\Admin\GuideController;

//adminpanel rutu

Route::get('/darkhube',function(){
    return view ('admin.dashboard');
});




// frontcontroller rutlari


Route::get('/', [FrontController::class, 'index'])->name('home');
Route::get('/destinations', [FrontController::class, 'destinations'])->name('destinations');
Route::get('/about', [FrontController::class, 'about'])->name('about');
Route::get('/internationaltours', [FrontController::class, 'internationaltours'])->name('internationaltours');
Route::get('/localtours', [FrontController::class, 'localtours'])->name('localtours');
Route::get('/packages', [FrontController::class, 'packages'])->name('packages');
Route::get('/packagesdetail', [FrontController::class, 'packagesdetail'])->name('packagesdetail');
Route::get('/hotels', [FrontController::class, 'hotels'])->name('hotels');
Route::get('/allhotels', [FrontController::class, 'allhotels'])->name('allhotels');
Route::get('/hoteldetails', [FrontController::class, 'hoteldetails'])->name('hoteldetails');
Route::get('/team', [FrontController::class, 'team'])->name('team');
Route::get('/teamdetail/{id}', [FrontController::class, 'teamdetail'])->name('teamdetail');
Route::get('/tourdetail/{id}', [FrontController::class, 'tourdetail'])->name('tourdetail');
Route::get('/faq', [FrontController::class, 'faq'])->name('faq');
Route::get('/contact', [FrontController::class, 'contact'])->name('contact');

// admin panel rutlari about hissede olan guides ve team hissesi ,teamdetail

Route::get('/darkhube/guides',[GuideController::class, 'index'])->name('admin.guides.index');
Route::get('/darkhube/guides/create',[GuideController::class, 'create'])->name('admin.guides.create');
Route::post('/darkhube/guides/store',[GuideController::class, 'store'])->name('admin.guides.store');
Route::get('/darkhube/guides/{id}/edit',[GuideController::class, 'edit'])->name('admin.guides.edit');
Route::put('/darkhube/guides/{id}/update',[GuideController::class, 'update'])->name('admin.guides.update');
Route::delete('/darkhube/guides/{id}/delete',[GuideController::class, 'destroy'])->name('admin.guides.destroy');

//destination rutlari

Route::get('/darkhube/destinations',[DestinationController::class, 'index'])->name('admin.destination.index');
Route::get('/darkhube/destinations/create',[DestinationController::class, 'create'])->name('admin.destination.create');
Route::post('/darkhube/destinations/store',[DestinationController::class, 'store'])->name('admin.destination.store');
Route::get('/darkhube/destinations/{id}/edit',[DestinationController::class, 'edit'])->name('admin.destination.edit');
Route::put('/darkhube/destinations/{id}/update',[DestinationController::class, 'update'])->name('admin.destination.update');
Route::delete('/darkhube/destinations/{id}/delete',[DestinationController::class, 'destroy'])->name('admin.destination.destroy');

// paket rutlari

Route::get('/darkhube/packages',[PackageController::class, 'index'])->name('admin.package.index');
Route::get('/darkhube/packages/create',[PackageController::class, 'create'])->name('admin.package.create');
Route::post('/darkhube/packages/store',[PackageController::class, 'store'])->name('admin.package.store');
Route::get('/darkhube/packages/{id}/edit',[PackageController::class, 'edit'])->name('admin.package.edit');
Route::put('/darkhube/packages/{id}/update',[PackageController::class, 'update'])->name('admin.package.update');
Route::delete('/darkhube/packages/{id}/delete',[PackageController::class, 'destroy'])->name('admin.package.delete');

//category rutlari
Route::get('/darkhube/categories',[CategoryController::class, 'index'])->name('admin.category.index');
Route::get('/darkhube/categories/create',[CategoryController::class, 'create'])->name('admin.category.create');
Route::post('/darkhube/categories/store',[CategoryController::class, 'store'])->name('admin.category.store');
Route::get('/darkhube/categories/{id}/edit',[CategoryController::class, 'edit'])->name('admin.category.edit');
Route::put('/darkhube/categories/{id}/update',[CategoryController::class, 'update'])->name('admin.category.update');
Route::delete('/darkhube/categories/{id}/delete',[CategoryController::class, 'destroy'])->name('admin.category.delete');
