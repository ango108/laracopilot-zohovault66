<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminListingController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Listings — STATIC routes MUST come before {slug} wildcard
Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');
Route::get('/listings/create', [ListingController::class, 'create'])->name('listings.create');
Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
Route::get('/my-listings', [ListingController::class, 'myListings'])->name('listings.mine');
Route::get('/search', [ListingController::class, 'search'])->name('listings.search');

// Listings — dynamic routes AFTER static ones
Route::get('/listings/{id}/edit', [ListingController::class, 'edit'])->name('listings.edit');
Route::put('/listings/{id}', [ListingController::class, 'update'])->name('listings.update');
Route::delete('/listings/{id}', [ListingController::class, 'destroy'])->name('listings.destroy');
Route::get('/listings/{slug}', [ListingController::class, 'show'])->name('listings.show');

// Category
Route::get('/category/{slug}', [ListingController::class, 'byCategory'])->name('listings.category');

// Messaging
Route::get('/inbox', [MessageController::class, 'inbox'])->name('messages.inbox');
Route::get('/inbox/{userId}', [MessageController::class, 'conversation'])->name('messages.conversation');
Route::post('/messages', [MessageController::class, 'send'])->name('messages.send');
Route::get('/messages/unread-count', [MessageController::class, 'unreadCount'])->name('messages.unread');

// Bidding
Route::get('/my-bids', [BidController::class, 'myBids'])->name('bids.mine');
Route::post('/listings/{id}/bid', [BidController::class, 'placeBid'])->name('bids.place');
Route::get('/listings/{id}/bids', [BidController::class, 'listBids'])->name('bids.list');
Route::put('/bids/{id}/respond', [BidController::class, 'respond'])->name('bids.respond');

// Profile
Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

// Admin Auth
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

// Admin Listings — static before dynamic
Route::get('/admin/listings', [AdminListingController::class, 'index'])->name('admin.listings.index');
Route::put('/admin/listings/{id}/approve', [AdminListingController::class, 'approve'])->name('admin.listings.approve');
Route::put('/admin/listings/{id}/reject', [AdminListingController::class, 'reject'])->name('admin.listings.reject');
Route::delete('/admin/listings/{id}', [AdminListingController::class, 'destroy'])->name('admin.listings.destroy');

// Admin Users
Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
Route::put('/admin/users/{id}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('admin.users.toggle');
Route::put('/admin/users/{id}/change-role', [AdminUserController::class, 'changeRole'])->name('admin.users.role');

// Admin Categories
Route::get('/admin/categories', [AdminCategoryController::class, 'index'])->name('admin.categories.index');
Route::get('/admin/categories/create', [AdminCategoryController::class, 'create'])->name('admin.categories.create');
Route::post('/admin/categories', [AdminCategoryController::class, 'store'])->name('admin.categories.store');
Route::get('/admin/categories/{id}/edit', [AdminCategoryController::class, 'edit'])->name('admin.categories.edit');
Route::put('/admin/categories/{id}', [AdminCategoryController::class, 'update'])->name('admin.categories.update');
Route::delete('/admin/categories/{id}', [AdminCategoryController::class, 'destroy'])->name('admin.categories.destroy');