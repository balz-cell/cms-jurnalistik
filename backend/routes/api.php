<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CarouselController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CommentController;
use App\Http\Controllers\Api\V1\ConfigurationController;
use App\Http\Controllers\Api\V1\ContentController;
use App\Http\Controllers\Api\V1\Dashboard\AnggotaJurnalController;
use App\Http\Controllers\Api\V1\Dashboard\CarouselController as DashboardCarouselController;
use App\Http\Controllers\Api\V1\Dashboard\DivisionController;
use App\Http\Controllers\Api\V1\OrganizationController;
use App\Http\Controllers\Api\V1\Dashboard\CategoryManagementController;
use App\Http\Controllers\Api\V1\Dashboard\ConfigurationController as DashboardConfigurationController;
use App\Http\Controllers\Api\V1\Dashboard\ContentManagementController;
use App\Http\Controllers\Api\V1\Dashboard\GalleryController as DashboardGalleryController;
use App\Http\Controllers\Api\V1\Dashboard\StatsController;
use App\Http\Controllers\Api\V1\Dashboard\UserManagementController;
use App\Http\Controllers\Api\V1\GalleryController;
use App\Http\Controllers\Api\V1\LikeController;
use App\Http\Controllers\Api\V1\SearchController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Version 1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // ==================== PUBLIC ROUTES ====================

    // Auth
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/register', [AuthController::class, 'register']);

    // Contents (Public)
    Route::get('/contents', [ContentController::class, 'index']);
    Route::get('/contents/trending', [ContentController::class, 'trending']);
    Route::get('/contents/featured', [ContentController::class, 'featured']);
    Route::get('/contents/{slug}', [ContentController::class, 'show']);

    // Categories (Public)
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{slug}', [CategoryController::class, 'show']);
    Route::get('/categories/{slug}/contents', [CategoryController::class, 'contents']);

    // Search
    Route::get('/search', [SearchController::class, 'search']);

    // Comments (Public read)
    Route::get('/contents/{content}/comments', [CommentController::class, 'index']);

    // Likes count (Public)
    Route::get('/contents/{content}/likes/count', [LikeController::class, 'count']);

    // Galleries (Public)
    Route::get('/galleries', [GalleryController::class, 'index']);

    // Carousels (Public)
    Route::get('/carousels', [CarouselController::class, 'index']);

    // Configurations (Public)
    Route::get('/configurations', [ConfigurationController::class, 'index']);

    // User Profile (Public)
    Route::get('/users/{username}', [UserController::class, 'profile']);

    // Organization (Public)
    Route::get('/organization/structure', [OrganizationController::class, 'structure']);
    Route::get('/organization/members', [OrganizationController::class, 'members']);

    // ==================== AUTHENTICATED ROUTES ====================
    Route::middleware('auth:sanctum')->group(function () {

        // Auth
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/me', [AuthController::class, 'me']);

        // Profile
        Route::put('/profile', [UserController::class, 'updateProfile']);

        // Likes (Auth)
        Route::post('/contents/{content}/like', [LikeController::class, 'toggle']);

        // Comments (Auth write)
        Route::post('/contents/{content}/comments', [CommentController::class, 'store']);
        Route::put('/comments/{comment}', [CommentController::class, 'update']);
        Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);

        // ==================== DASHBOARD WRITE ROUTES (Auth Required) ====================

        // Content Management Write (Admin)
        Route::middleware('role:admin')->group(function () {
            Route::post('/dashboard/contents', [ContentManagementController::class, 'store']);
            Route::put('/dashboard/contents/{content}', [ContentManagementController::class, 'update']);
            Route::delete('/dashboard/contents/{content}', [ContentManagementController::class, 'destroy']);
            Route::patch('/dashboard/contents/{content}/publish', [ContentManagementController::class, 'publish']);
            Route::patch('/dashboard/contents/{content}/archive', [ContentManagementController::class, 'archive']);
        });

        // Admin Management Write
        Route::middleware('role:admin')->group(function () {
            Route::post('/dashboard/users', [UserManagementController::class, 'store']);
            Route::put('/dashboard/users/{user}', [UserManagementController::class, 'update']);
            Route::delete('/dashboard/users/{user}', [UserManagementController::class, 'destroy']);
            Route::patch('/dashboard/users/{user}/toggle-active', [UserManagementController::class, 'toggleActive']);

            Route::post('/dashboard/categories', [CategoryManagementController::class, 'store']);
            Route::put('/dashboard/categories/{category}', [CategoryManagementController::class, 'update']);
            Route::delete('/dashboard/categories/{category}', [CategoryManagementController::class, 'destroy']);

            Route::post('/dashboard/galleries', [DashboardGalleryController::class, 'store']);
            Route::delete('/dashboard/galleries/{gallery}', [DashboardGalleryController::class, 'destroy']);

            Route::post('/dashboard/carousels', [DashboardCarouselController::class, 'store']);
            Route::put('/dashboard/carousels/{carousel}', [DashboardCarouselController::class, 'update']);
            Route::delete('/dashboard/carousels/{carousel}', [DashboardCarouselController::class, 'destroy']);

            Route::put('/dashboard/configurations', [DashboardConfigurationController::class, 'update']);
            Route::post('/dashboard/configurations/logo', [DashboardConfigurationController::class, 'uploadLogo']);
            Route::post('/dashboard/configurations/hero-image', [DashboardConfigurationController::class, 'uploadHeroImage']);

            // Divisions
            Route::post('/dashboard/divisions', [DivisionController::class, 'store']);
            Route::put('/dashboard/divisions/{division}', [DivisionController::class, 'update']);
            Route::delete('/dashboard/divisions/{division}', [DivisionController::class, 'destroy']);

            // Anggota Jurnals
            Route::post('/dashboard/anggota', [AnggotaJurnalController::class, 'store']);
            Route::match(['put', 'post'], '/dashboard/anggota/{anggotaJurnal}', [AnggotaJurnalController::class, 'update']);
            Route::delete('/dashboard/anggota/{anggotaJurnal}', [AnggotaJurnalController::class, 'destroy']);
        });
    });

    // ==================== DASHBOARD READ ROUTES (Public) ====================

    // Stats
    Route::get('/dashboard/stats/my', [StatsController::class, 'myStats']);
    Route::get('/dashboard/stats', [StatsController::class, 'overview']);

    // Content Management (Read only)
    Route::get('/dashboard/contents', [ContentManagementController::class, 'index']);
    Route::get('/dashboard/contents/{content}', [ContentManagementController::class, 'show']);

    // User Management (Read only)
    Route::get('/dashboard/users', [UserManagementController::class, 'index']);
    Route::get('/dashboard/users/{user}', [UserManagementController::class, 'show']);

    // Category Management (Read only)
    Route::get('/dashboard/categories', [CategoryManagementController::class, 'index']);
    Route::get('/dashboard/categories/{category}', [CategoryManagementController::class, 'show']);

    // Gallery Management (Read only)
    Route::get('/dashboard/galleries', [DashboardGalleryController::class, 'index']);

    // Carousel Management (Read only)
    Route::get('/dashboard/carousels', [DashboardCarouselController::class, 'index']);

    // Configuration Management (Read only)
    Route::get('/dashboard/configurations', [DashboardConfigurationController::class, 'index']);

    // Divisions (Read)
    Route::get('/dashboard/divisions', [DivisionController::class, 'index']);

    // Anggota Jurnals (Read)
    Route::get('/dashboard/anggota', [AnggotaJurnalController::class, 'index']);
    Route::get('/dashboard/anggota/{anggotaJurnal}', [AnggotaJurnalController::class, 'show']);
});