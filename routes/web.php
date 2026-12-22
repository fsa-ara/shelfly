<?php

use App\Http\Controllers\Account\ProfileController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\GlideController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Inventory\Admin\CategoryController;
use App\Http\Controllers\Inventory\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Inventory\User\ProductController as UserProductController;
use Illuminate\Support\Facades\Route;

Route::middleware('localization')
    ->group(function () {
        Route::get('/', [HomeController::class, 'index'])
            ->name('home');

        Route::prefix('auth')
            ->group(function () {
                Route::middleware('guest')
                    ->group(function () {
                        Route::get('/sign-in', [LoginController::class, 'index'])
                            ->name('login');
                        Route::post('/sign-in', [LoginController::class, 'authenticate'])
                            ->name('login.authenticate');
                        Route::get('/sign-up', [RegisterController::class, 'index'])
                            ->name('register');
                        Route::post('/sign-up', [RegisterController::class, 'store'])
                            ->name('register.store');

                        Route::get('/forgot-password', [ForgotPasswordController::class, 'index'])
                            ->name('password.request');
                        Route::post('/forgot-password', [ForgotPasswordController::class, 'send'])
                            ->name('password.email');
                        Route::get('/reset-password/{token}', [ResetPasswordController::class, 'index'])
                            ->name('password.reset');
                        Route::post('/reset-password', [ResetPasswordController::class, 'update'])
                            ->name('password.update');
                    });

                Route::middleware('auth')
                    ->group(function () {
                        Route::post('/sign-out', [LogoutController::class, 'deauthenticate'])
                            ->name('logout.deauthenticate');

                        Route::middleware('unverified')
                            ->group(function () {
                                Route::get('/email/verify', [EmailVerificationController::class, 'index'])
                                    ->name('verification.notice');
                                Route::post('/email/verify', [EmailVerificationController::class, 'send'])
                                    ->middleware('throttle:3,1')
                                    ->name('verification.send');
                                Route::get('/email/verify/{uuid}/{hash}', [EmailVerificationController::class, 'verify'])
                                    ->middleware('signed')
                                    ->name('verification.verify');
                            });
                    });
            });

        Route::prefix('account')
            ->group(function () {
                Route::middleware(['auth', 'verified'])
                    ->group(function () {
                        Route::get('/profile', [ProfileController::class, 'index'])
                            ->name('profile');
                        Route::post('/profile/information', [ProfileController::class, 'updateInformation'])
                            ->name('profile.update.information');
                        Route::post('/profile/security', [ProfileController::class, 'updateSecurity'])
                            ->name('profile.update.security');
                        Route::post('/profile/delete', [ProfileController::class, 'delete'])
                            ->name('profile.delete');
                    });
            });

        Route::prefix('admin')
            ->group(function () {
                Route::middleware(['auth', 'admin', 'verified'])
                    ->group(function () {
                        Route::get('/categories', [CategoryController::class, 'index'])
                            ->name('admin.categories');
                        Route::post('/categories/delete', [CategoryController::class, 'allDelete'])
                            ->name('admin.categories.delete');
                        Route::get('/category/add', [CategoryController::class, 'add'])
                            ->name('admin.category.add');
                        Route::post('/category/create', [CategoryController::class, 'create'])
                            ->name('admin.category.create');
                        Route::get('/category/edit/{uuid}', [CategoryController::class, 'edit'])
                            ->name('admin.category.edit');
                        Route::post('/category/edit/{uuid}', [CategoryController::class, 'update'])
                            ->name('admin.category.update');
                        Route::post('/category/delete/{uuid}', [CategoryController::class, 'delete'])
                            ->name('admin.category.delete');

                        Route::get('/products', [AdminProductController::class, 'index'])
                            ->name('admin.products');
                        Route::post('/products/delete', [AdminProductController::class, 'allDelete'])
                            ->name('admin.products.delete');
                        Route::get('/product/add', [AdminProductController::class, 'add'])
                            ->name('admin.product.add');
                        Route::post('/product/create', [AdminProductController::class, 'create'])
                            ->name('admin.product.create');
                        Route::get('/product/edit/{uuid}', [AdminProductController::class, 'edit'])
                            ->name('admin.product.edit');
                        Route::post('/product/edit/{uuid}', [AdminProductController::class, 'update'])
                            ->name('admin.product.update');
                        Route::post('/product/delete/{uuid}', [AdminProductController::class, 'delete'])
                            ->name('admin.product.delete');
                    });
            });

        Route::prefix('inventory')
            ->group(function () {
                Route::middleware(['auth', 'verified'])
                    ->group(function () {
                        Route::get('/products', [UserProductController::class, 'index'])
                            ->name('user.products');
                        Route::post('/products/delete', [UserProductController::class, 'allDelete'])
                            ->name('user.products.delete');
                        Route::get('/product/verify', [UserProductController::class, 'verify'])
                            ->name('user.product.verify');
                        Route::post('/product/verify', [UserProductController::class, 'verifyBarcode'])
                            ->name('user.product.verify.barcode');
                        Route::get('/product/add', [UserProductController::class, 'add'])
                            ->name('user.product.add');
                        Route::post('/product/create/{uuid}', [UserProductController::class, 'create'])
                            ->name('user.product.create');
                        Route::get('/product/edit/{uuid}', [UserProductController::class, 'edit'])
                            ->name('user.product.edit');
                        Route::post('/product/edit/{uuid}', [UserProductController::class, 'update'])
                            ->name('user.product.update');
                        Route::post('/product/delete/{uuid}', [UserProductController::class, 'delete'])
                            ->name('user.product.delete');
                    });
            });
    });

Route::get('/storage/images/{path}', [GlideController::class, 'show'])
    ->where('path', '.*');
