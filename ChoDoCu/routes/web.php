<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\TradeController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ListingHistoryController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminCategoryController;
/*
|--------------------------------------------------------------------------
| Trang chủ
|--------------------------------------------------------------------------
*/

Route::get('/', [CategoryController::class, 'index'])
    ->name('home');

Route::get('/main', [AuthController::class, 'main'])
    ->name('main');

/*
|--------------------------------------------------------------------------
| Quản trị hệ thống
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->middleware(['auth', 'role:admin,super-admin'])
    ->group(function () {

        // Trang tổng quan Admin
        Route::get('/', [AdminController::class, 'index'])
            ->name('admin');

        // Xem chi tiết tin đăng
        Route::get(
            '/listings/{listing}/preview',
            [AdminController::class, 'previewListing']
        )->name('admin.listings.preview');

        // Kiểm duyệt tin đăng
        Route::patch(
            '/listings/{listing}/moderate',
            [AdminController::class, 'moderateListing']
        )->name('admin.listings.moderate');
        // Xem chi tiết người dùng
        Route::get('/users/{user}', [
            AdminUserController::class,
            'show'
        ])->name('admin.users.show');

        // Khóa và mở khóa người dùng
        Route::patch('/users/{user}/moderate', [
            AdminUserController::class,
            'moderate'
        ])->name('admin.users.moderate');
        // Phân quyền người dùng
        Route::patch('/users/{user}/role', [
            AdminUserController::class,
            'updateRole'
        ])
            ->middleware('role:super-admin')
            ->name('admin.users.role');
        // Quản lý danh mục
        Route::get(
            '/categories',
            [AdminCategoryController::class, 'index']
        )->name('admin.categories.index');

        Route::get(
            '/categories/create',
            [AdminCategoryController::class, 'create']
        )->name('admin.categories.create');

        Route::post(
            '/categories',
            [AdminCategoryController::class, 'store']
        )->name('admin.categories.store');

        Route::get(
            '/categories/{category}/edit',
            [AdminCategoryController::class, 'edit']
        )->name('admin.categories.edit');

        Route::put(
            '/categories/{category}',
            [AdminCategoryController::class, 'update']
        )->name('admin.categories.update');

        Route::patch(
            '/categories/{category}/status',
            [AdminCategoryController::class, 'toggleStatus']
        )->name('admin.categories.status');
    });

/*
|--------------------------------------------------------------------------
| Danh mục sản phẩm
|--------------------------------------------------------------------------
*/

Route::get('/categories/{slug}', [CategoryController::class, 'show'])
    ->name('categories.show');

Route::get('/categories/{id}/children', [CategoryController::class, 'children'])
    ->name('categories.children');

/*
|--------------------------------------------------------------------------
| Chi tiết sản phẩm và tìm kiếm
|--------------------------------------------------------------------------
*/

Route::get('/listings/{slug}', [ProductController::class, 'show'])
    ->name('listings.show');

Route::get('/search', [SearchController::class, 'index'])
    ->name('search');

/*
|--------------------------------------------------------------------------
| Đăng nhập và đăng ký
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'index'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Chức năng yêu cầu đăng nhập
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(
    function () {

        /*
    |--------------------------------------------------------------------------
    | Quản lý tài khoản cá nhân
    |--------------------------------------------------------------------------
    */
        Route::get(
            '/reports',
            [ReportController::class, 'index']
        )
            ->name('admin.reports');

        Route::patch(
            '/reports/{report}',
            [ReportController::class, 'resolve']
        )
            ->name('admin.reports.resolve');
        Route::get('/profile', [ProfileController::class, 'profile'])
            ->name('profile');

        Route::get('/profile/edit', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
            ->name('profile.password.update');

        Route::get('/profile/{user}', [ProfileController::class, 'show'])
            ->name('profile.show');

        /*
    |--------------------------------------------------------------------------
    | Tin nhắn
    |--------------------------------------------------------------------------
    */

        // CHAT
        Route::get('/chat', [ChatController::class, 'index'])
            ->name('chat.index');

        Route::post('/chat/start/{listing}', [ChatController::class, 'start'])
            ->name('chat.start');

        Route::get('/chat/unread-count', [ChatController::class, 'unreadCount'])
            ->name('chat.unreadCount');

        Route::get('/chat/{conversation}', [ChatController::class, 'show'])
            ->name('chat.show');

        Route::post('/chat/{conversation}/send', [ChatController::class, 'send'])
            ->name('chat.send');

        Route::post('/chat/{conversation}/read', [ChatController::class, 'markAsRead'])
            ->name('chat.read');

        /*
    |--------------------------------------------------------------------------
    | Đăng tin sản phẩm
    |--------------------------------------------------------------------------
    */

        Route::get('/createnews', [NewsController::class, 'index'])
            ->name('createnews');

        Route::post('/createnews', [NewsController::class, 'store'])
            ->name('listings.store');

        /*
    |--------------------------------------------------------------------------
    | Quản lý tin đăng cá nhân
    |--------------------------------------------------------------------------
    */

        Route::get('/manage-listings', [ProductController::class, 'manage'])
            ->name('listings.manage');

        Route::get('/listings/{listing}/edit', [NewsController::class, 'edit'])
            ->name('listings.edit');

        Route::put('/listings/{listing}', [NewsController::class, 'update'])
            ->name('listings.update');



        // THÔNG BÁO HỆ THỐNG

        Route::get(
            '/notifications',
            [NotificationController::class, 'index']
        )
            ->name('notifications.index');

        Route::post(
            '/notifications/read-all',
            [NotificationController::class, 'markAllAsRead']
        )
            ->name('notifications.readAll');

        Route::post(
            '/notifications/{id}/read',
            [NotificationController::class, 'markAsRead']
        )
            ->name('notifications.read');
        Route::post(
            '/listings/{listing}/report',
            [ReportController::class, 'store']
        )
            ->middleware('throttle:10,1')
            ->name('reports.store');

        // SẢN PHẨM YÊU THÍCH

        Route::get(
            '/favorites',
            [FavoriteController::class, 'index']
        )
            ->name('favorites.index');

        Route::put(
            '/favorites/{listing}',
            [FavoriteController::class, 'store']
        )
            ->name('favorites.store');

        Route::delete(
            '/favorites/{listingId}',
            [FavoriteController::class, 'destroy']
        )
            ->whereNumber('listingId')
            ->name('favorites.destroy');
        // GIAO DỊCH VÀ ĐÁNH GIÁ

        Route::get(
            '/chat/{conversation}/trade',
            [TradeController::class, 'panel']
        )
            ->name('trades.panel');

        Route::post(
            '/chat/{conversation}/trade',
            [TradeController::class, 'store']
        )
            ->name('trades.store');

        Route::patch(
            '/trades/{trade}',
            [TradeController::class, 'update']
        )
            ->name('trades.update');

        Route::post(
            '/trades/{trade}/review',
            [ReviewController::class, 'store']
        )
            ->name('reviews.store');
        // Lịch sử sản phẩm đã xem
        Route::get('/viewed-listings', [
            ListingHistoryController::class,
            'index'
        ])->name('listings.history');

        // Xóa lịch sử
        Route::delete('/viewed-listings', [
            ListingHistoryController::class,
            'clear'
        ])->name('listings.history.clear');
    }

);
