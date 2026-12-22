<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Admin\FreeServiceController as AdminFreeServiceController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\PartnerController as AdminPartnerController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\FreeServiceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Public Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/free-services', [FreeServiceController::class, 'index'])->name('free-services.index');
Route::get('/free-services/{id}', [FreeServiceController::class, 'show'])->name('free-services.show');
Route::get('/free-services/{id}/download', [FreeServiceController::class, 'download'])->name('free-services.download');
Route::get('/customer-feedbacks', [FeedbackController::class, 'index'])->name('feedbacks.index');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');

// Public AJAX Endpoints
Route::post('/api/contact', [ContactController::class, 'store'])->name('api.contact');
Route::post('/api/reviews', [ProductController::class, 'storeReview'])->name('api.reviews');
Route::post('/api/service-reviews', [FreeServiceController::class, 'storeReview'])->name('api.service-reviews');

// Admin Auth
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Products
        Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
        Route::get('/products/new', [AdminProductController::class, 'create'])->name('products.create');
        Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
        Route::post('/api/products', [AdminProductController::class, 'save'])->name('products.save');
        Route::delete('/api/products/{id}', [AdminProductController::class, 'destroy'])->name('products.destroy');

        // Free Services
        Route::get('/free-services', [AdminFreeServiceController::class, 'index'])->name('free-services.index');
        Route::get('/free-services/new', [AdminFreeServiceController::class, 'create'])->name('free-services.create');
        Route::get('/free-services/{id}/edit', [AdminFreeServiceController::class, 'edit'])->name('free-services.edit');
        Route::post('/api/free-services', [AdminFreeServiceController::class, 'save'])->name('free-services.save');
        Route::delete('/api/free-services/{id}', [AdminFreeServiceController::class, 'destroy'])->name('free-services.destroy');

        // Product Reviews
        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::get('/reviews/new', [AdminReviewController::class, 'create'])->name('reviews.create');
        Route::get('/reviews/{id}/edit', [AdminReviewController::class, 'edit'])->name('reviews.edit');
        Route::post('/api/reviews', [AdminReviewController::class, 'save'])->name('reviews.save');
        Route::delete('/api/reviews/{id}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

        // Partners
        Route::get('/partners', [AdminPartnerController::class, 'index'])->name('partners.index');
        Route::get('/partners/new', [AdminPartnerController::class, 'create'])->name('partners.create');
        Route::get('/partners/{id}/edit', [AdminPartnerController::class, 'edit'])->name('partners.edit');
        Route::post('/api/partners', [AdminPartnerController::class, 'save'])->name('partners.save');
        Route::delete('/api/partners/{id}', [AdminPartnerController::class, 'destroy'])->name('partners.destroy');

        // Feedbacks
        Route::get('/feedbacks', [AdminFeedbackController::class, 'index'])->name('feedbacks.index');
        Route::get('/feedbacks/new', [AdminFeedbackController::class, 'create'])->name('feedbacks.create');
        Route::get('/feedbacks/{id}/edit', [AdminFeedbackController::class, 'edit'])->name('feedbacks.edit');
        Route::post('/api/feedbacks', [AdminFeedbackController::class, 'save'])->name('feedbacks.save');
        Route::delete('/api/feedbacks/{id}', [AdminFeedbackController::class, 'destroy'])->name('feedbacks.destroy');

        // Messages
        Route::get('/messages', [AdminMessageController::class, 'index'])->name('messages.index');
        Route::post('/api/messages/action', [AdminMessageController::class, 'action'])->name('messages.action');
    });
});
