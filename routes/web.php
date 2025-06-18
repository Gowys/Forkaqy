<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\LogoController;
use App\Http\Controllers\Admin\CarouselController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\MustHaveItemController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AuthController;

// Rute Publik
Route::get('/splash', function () {
    return view('splash');
});

Route::get('/', function () {
    return redirect('/splash');
})->name('home');

// Rute Halaman Guest
Route::get('/landing', [HomeController::class, 'index'])->name('landing');
Route::get('/about', [HomeController::class, 'about']);
Route::get('/must-have-items', [HomeController::class, 'mustHaveItems']);
Route::get('/faq', [HomeController::class, 'faq']);
Route::get('/contact', [HomeController::class, 'contact']);
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

Route::post('/track/whatsapp-click', function (Request $request) {
    \App\Models\WhatsappClick::create([
        // 'url' => $request->url,
        // 'element_id' => $request->element_id,
        'ip_address' => $request->ip(),
        'user_agent' => $request->userAgent(),
        // 'clicked_at' => now()
    ]);
    // return response()->json(['success' => true]);
    return redirect()->route('landing');
});

Route::post('/track/navbar-click', function (Request $request) {
    \App\Models\NavbarClick::create([
        'menu_item' => $request->menu_item,
        'ip_address' => $request->ip(),
        'user_agent' => $request->userAgent()
    ]);
    return response()->json(['success' => true]);
});

// kalau carousels doang
// Route::post('/track/link-click', function (Request $request) {
//     \App\Models\LinkClick::create([
//         'link_url' => $request->url,
//         'link_type' => $request->link_type ?? 'general',
//         // 'element_id' => $request->element_id,
//         'ip_address' => $request->ip(),
//         'user_agent' => $request->userAgent()
//     ]);
//     return response()->json(['success' => true]);
// });

Route::post('/track/link-click', function (Request $request) {
    \App\Models\LinkClick::create([
        'url' => $request->url,
        // 'element_id' => $request->element_id,
        'link_type' => $request->link_type,
        'link_text' => $request->link_text,
        'product_id' => $request->product_id,
        'ip_address' => $request->ip(),
        'user_agent' => $request->userAgent()
    ]);
    return response()->json(['success' => true]);
});

// routes/web.php
// Admin Auth Routes
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    // Password Reset Routes
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('admin.password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('admin.password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('admin.password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('admin.password.update');
    Route::post('/change-password', [AuthController::class, 'changePassword'])
        ->name('admin.password.change')
        ->middleware('auth:admin');

    // Protect all other admin routes
    Route::middleware(['auth:admin'])->group(function () {

        // Route::prefix('admin')->group(function () {
        // Dashboard utama
        // Route::get('/', function () {
        //     return view('admin.dashboard-landing');
        // })->name('admin.dashboard');

        Route::get('/', [AnalyticsController::class, 'dashboard'])->name('admin.dashboard');
        Route::post('/analytics/save', [AnalyticsController::class, 'saveSnapshot'])->name('admin.analytics.save');
        Route::post('/analytics/reset', [AnalyticsController::class, 'resetData'])->name('admin.analytics.reset');
        Route::delete('/analytics/snapshot/{id}', [AnalyticsController::class, 'deleteSnapshot'])->name('admin.analytics.delete');
        Route::get('/analytics/chart', [AnalyticsController::class, 'getChartData'])->name('admin.analytics.chart');
        Route::delete('/analytics/snapshot/{id}', [AnalyticsController::class, 'deleteSnapshot'])
            ->name('admin.analytics.delete');

        // // Tracking routes
        // Route::post('/track/page-view', function (Request $request) {
        //     \App\Models\PageView::create([
        //         'page_url' => $request->page_url,
        //         'ip_address' => $request->ip(),
        //         'user_agent' => $request->userAgent(),
        //         'referrer' => $request->referrer
        //     ]);
        //     return response()->json(['success' => true]);
        // });

        // Route::post('/track/link-click', function (Request $request) {
        //     \App\Models\LinkClick::create([
        //         'link_url' => $request->url,
        //         'link_type' => $request->type,
        //         'product_id' => $request->product_id,
        //         'ip_address' => $request->ip(),
        //         'user_agent' => $request->userAgent()
        //     ]);
        //     return response()->json(['success' => true]);
        // });

        Route::post('/track/product-view', function (Request $request) {
            // Anda bisa menambahkan logic khusus untuk product view jika perlu
            return response()->json(['success' => true]);
        });

        // Manajemen Navigasi
        Route::get('/navigation', [LogoController::class, 'index'])->name('admin.navigation');
        Route::post('/navigation/update', [LogoController::class, 'update'])->name('admin.logo.update');

        // Manajemen Landing Page (Carousel)
        Route::get('/landing-page', [CarouselController::class, 'index'])->name('admin.landing-page');
        Route::post('/landing-page/update/{id}', [CarouselController::class, 'update'])->name('admin.carousel.update');

        // Manajemen About
        Route::get('/about', [AboutController::class, 'edit'])->name('admin.about');
        Route::post('/about/update', [AboutController::class, 'update'])->name('admin.about.update');

        // Manajemen Category
        // Route::get('/category', function () {
        //     return view('admin.dashboard-category');
        // })->name('admin.category');

        // Categories & Products
        Route::get('/category', [CategoryController::class, 'index'])->name('admin.category');

        // Category routes
        Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
        Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('admin.categories.update');
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

        // Product routes
        Route::post('/products', [ProductController::class, 'store'])->name('admin.products.store');
        Route::put('/products/{id}', [ProductController::class, 'update'])->name('admin.products.update');
        Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

        // Manajemen Must Have Item
        Route::get('/musthaveitem', [MustHaveItemController::class, 'index'])->name('admin.musthaveitem');
        Route::post('/musthaveitem/add/{id}', [MustHaveItemController::class, 'addToFeatured'])->name('admin.musthaveitem.add');
        Route::post('/musthaveitem/remove/{id}', [MustHaveItemController::class, 'removeFromFeatured'])->name('admin.musthaveitem.remove');

        // Manajemen FAQ
        Route::prefix('admin/faq')->group(function () {
            Route::get('/', [FaqController::class, 'index'])->name('admin.faq');
            Route::post('/', [FaqController::class, 'store'])->name('admin.faq.store');
            Route::post('/guest-question', [FaqController::class, 'storeGuestQuestion'])->name('faq.guest-question');
            Route::post('/update/{id}', [FaqController::class, 'update'])->name('admin.faq.update');
            Route::match(['PUT', 'POST'], '/update/{id}', [FaqController::class, 'update'])->name('admin.faq.update');
            Route::post('/visibility/{id}', [FaqController::class, 'updateVisibility'])->name('admin.faq.visibility');
            Route::post('/update-order', [FaqController::class, 'updateOrder'])->name('admin.faq.update-order');
            Route::delete('/delete/{id}', [FaqController::class, 'destroy'])->name('admin.faq.delete');
        });

        // Manajemen Contact Us
        Route::get('/contact-us', [ContactController::class, 'index'])->name('admin.contact-us');
        Route::post('/contact-us/update', [ContactController::class, 'update'])->name('admin.contact.update');
    });
});