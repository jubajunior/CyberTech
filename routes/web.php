<?php

use App\Http\Controllers\AboutPageController;
use App\Http\Controllers\AdminCustomerStoryController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CollaborationPartnerController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\CustomerStoryController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeHeroActionController;
use App\Http\Controllers\HomeHeroController;
use App\Http\Controllers\HomeHeroMetricController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\OrderManagementController;
use App\Http\Controllers\PaymentMethodManagementController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiteSettingController;
use App\Http\Controllers\SoftServiceController;
use App\Http\Controllers\SuperAdminDashboardController;
use App\Http\Controllers\SupportRequestController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\WishlistController;
use App\Models\Category;
use App\Models\CollaborationPartner;
use App\Models\CustomerStory;
use App\Models\HomeHero;
use App\Models\HomeHeroAction;
use App\Models\HomeHeroMetric;
use App\Models\Product;
use App\Models\SoftService;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $services = SoftService::with('media')->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    $categoriesQuery = Category::where('is_active', true)
        ->withCount(['products' => fn ($query) => $query->where('is_active', true)])
        ->when($services->isEmpty(), fn ($query) => $query->where('slug', '!=', 'digital-services'))
        ->orderBy('sort_order');

    $categories = $categoriesQuery->get()
        ->sortBy(fn (Category $category): int => $category->slug === 'digital-services' ? 0 : 1)
        ->values()
        ->map(function (Category $category) use ($services) {
            $icons = [
                'laptops' => 'laptop',
                'smartphones' => 'phone',
                'gaming' => 'gaming',
                'audio' => 'audio',
                'accessories' => 'accessory',
                'digital-services' => 'digital-service',
                'mouse' => 'mouse',
                'keyboard' => 'keyboard',
            ];

            return [
                'name' => $category->name,
                'slug' => $category->slug,
                'icon' => $icons[$category->slug] ?? 'home',
                'count' => $category->slug === 'digital-services'
                    ? __(':count services', ['count' => $services->count()])
                    : __(':count products', ['count' => $category->products_count]),
                'is_service' => $category->slug === 'digital-services',
            ];
        })
        ->all();

    $featuredProducts = Product::with('category')
        ->where('is_active', true)
        ->where(function ($query) {
            $query->where('is_featured', true)->orWhere('stock', '>', 0);
        })
        ->latest()
        ->limit(6)
        ->get()
        ->map(fn (Product $product) => [
            'slug' => $product->slug,
            'name' => $product->name,
            'category' => $product->category?->name ?? 'Products',
            'price' => '৳'.number_format((float) $product->price, 0),
            'old' => $product->compare_at_price ? '৳'.number_format((float) $product->compare_at_price, 0) : '',
            'badge' => $product->is_featured ? 'নতুন' : 'বেস্টসেলার',
            'image' => $product->image_url ?: 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=800&q=85',
        ]);

    $newArrivals = Product::with('category')
        ->where('is_active', true)
        ->latest()
        ->limit(4)
        ->get();

    $collaborators = CollaborationPartner::where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();

    $testimonials = Testimonial::where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();
    $hero = HomeHero::current();
    $heroActions = HomeHeroAction::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
    $heroMetrics = HomeHeroMetric::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();

    return view('home', compact('categories', 'featuredProducts', 'newArrivals', 'collaborators', 'testimonials', 'services', 'hero', 'heroActions', 'heroMetrics'));
})->name('home');

Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');

Route::get('/products', [ProductController::class, 'catalog'])->name('products.index');
Route::get('/products/suggestions', [ProductController::class, 'suggestions'])->name('products.suggestions');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/customer-stories', [CustomerStoryController::class, 'index'])->name('customer-stories.index');
Route::get('/customer-stories/{customerStory:slug}', [CustomerStoryController::class, 'show'])->name('customer-stories.show');
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/digital-services', [SoftServiceController::class, 'catalog'])->name('digital-services.index');
Route::get('/digital-services/{softService:slug}', [SoftServiceController::class, 'show'])->name('digital-services.show');
Route::get('/about', [AboutPageController::class, 'show'])->name('about');
Route::get('/faq', [FaqController::class, 'publicIndex'])->name('faq');
Route::get('/contact', [SupportRequestController::class, 'contact'])->name('contact');
Route::post('/contact', [SupportRequestController::class, 'store'])->name('contact.submit');
Route::view('/privacy', 'support.privacy')->name('privacy');
Route::view('/terms', 'support.terms')->name('terms');
Route::view('/return-refund', 'support.return-refund')->name('return-refund');
Route::view('/shipping-policy', 'support.shipping')->name('shipping-policy');
Route::get('/robots.txt', fn () => response("User-agent: *\nAllow: /\nSitemap: ".route('sitemap'), 200, ['Content-Type' => 'text/plain']));
Route::get('/sitemap.xml', function () {
    $products = Product::where('is_active', true)->orderBy('updated_at')->get();
    $customerStories = CustomerStory::where('is_active', true)->orderBy('updated_at')->get();

    return response()->view('seo.sitemap', ['products' => $products, 'customerStories' => $customerStories])
        ->header('Content-Type', 'application/xml');
})->name('sitemap');
Route::post('/cart/{product:slug}', [CartController::class, 'store'])->name('cart.store');
Route::post('/digital-services/{softService:slug}/cart', [CartController::class, 'storeService'])->name('digital-services.cart.store');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::put('/cart/{product:slug}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{product:slug}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::delete('/digital-services/{softService:slug}/cart', [CartController::class, 'destroyService'])->name('digital-services.cart.destroy');
Route::post('/coupon/apply', [CouponController::class, 'apply'])->name('coupon.apply');
Route::delete('/coupon/remove', [CouponController::class, 'remove'])->name('coupon.remove');
Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::post('/buy-now/{product:slug}', [CheckoutController::class, 'buyNow'])->name('checkout.buy-now');
Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/orders/{order}/requirements/{requirement}/download', [CheckoutController::class, 'downloadRequirement'])
    ->name('order-requirements.download');
Route::get('/payment-methods/{paymentMethod}/qr-image', [PaymentMethodManagementController::class, 'qrImage'])
    ->name('payment-methods.qr-image');

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('throttle:login')
    ->name('login.store');

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

Route::post('/language', [LanguageController::class, 'update'])->name('language.update');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/address', [ProfileController::class, 'updateAddress'])->name('profile.address.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/dashboard', CustomerDashboardController::class)
        ->name('customer.dashboard');
    Route::get('/orders', [OrderManagementController::class, 'customerIndex'])->name('orders.index');
    Route::get('/orders/{order}', [OrderManagementController::class, 'track'])->name('orders.track');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product:slug}/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist/{wishlistItem}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
    Route::post('/products/{product:slug}/reviews', [ProductReviewController::class, 'store'])->name('products.reviews.store');
});

Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/super-admin/dashboard', SuperAdminDashboardController::class)
        ->name('super-admin.dashboard');
    Route::get('/super-admin/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::post('/super-admin/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::put('/super-admin/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/super-admin/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');
    Route::get('/super-admin/products', [ProductController::class, 'index'])->name('admin.products.index');
    Route::post('/super-admin/products', [ProductController::class, 'store'])->name('admin.products.store');
    Route::put('/super-admin/products/{product}', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/super-admin/products/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');
    Route::patch('/super-admin/products/{product}/status', [ProductController::class, 'toggleStatus'])->name('admin.products.status');
    Route::patch('/super-admin/products/{product}/featured', [ProductController::class, 'toggleFeatured'])->name('admin.products.featured');
    Route::get('/super-admin/orders', [OrderManagementController::class, 'adminIndex'])->name('admin.orders.index');
    Route::get('/super-admin/orders/export', [OrderManagementController::class, 'exportAdmin'])->name('admin.orders.export');
    Route::get('/super-admin/orders/{order}/payment-proof', [OrderManagementController::class, 'downloadPaymentProof'])->name('admin.orders.payment-proof');
    Route::get('/super-admin/orders/{order}/payment-proof/preview', [OrderManagementController::class, 'previewPaymentProof'])->name('admin.orders.payment-proof.preview');
    Route::post('/super-admin/orders', [OrderManagementController::class, 'storeAdmin'])->name('admin.orders.store');
    Route::put('/super-admin/orders/{order}', [OrderManagementController::class, 'updateAdmin'])->name('admin.orders.update');
    Route::patch('/super-admin/orders/{order}/status', [OrderManagementController::class, 'updateStatus'])->name('admin.orders.status');
    Route::patch('/super-admin/orders/{order}/payment-status', [OrderManagementController::class, 'updatePaymentStatus'])->name('admin.orders.payment-status');
    Route::patch('/super-admin/orders/{order}/shipment', [OrderManagementController::class, 'updateShipment'])->name('admin.orders.shipment');
    Route::patch('/super-admin/orders/{order}/archive', [OrderManagementController::class, 'archive'])->name('admin.orders.archive');
    Route::patch('/super-admin/orders/{order}/restore', [OrderManagementController::class, 'restore'])->name('admin.orders.restore');
    Route::get('/super-admin/payment-methods', [PaymentMethodManagementController::class, 'index'])->name('admin.payment-methods.index');
    Route::post('/super-admin/payment-methods', [PaymentMethodManagementController::class, 'store'])->name('admin.payment-methods.store');
    Route::put('/super-admin/payment-methods/{paymentMethod}', [PaymentMethodManagementController::class, 'update'])->name('admin.payment-methods.update');
    Route::get('/super-admin/coupons', [CouponController::class, 'index'])->name('admin.coupons.index');
    Route::post('/super-admin/coupons', [CouponController::class, 'store'])->name('admin.coupons.store');
    Route::delete('/super-admin/coupons/{coupon}', [CouponController::class, 'destroy'])->name('admin.coupons.destroy');
    Route::get('/super-admin/reviews', [ProductReviewController::class, 'adminIndex'])->name('admin.reviews.index');
    Route::patch('/super-admin/reviews/{review}/approve', [ProductReviewController::class, 'approve'])->name('admin.reviews.approve');
    Route::delete('/super-admin/reviews/{review}', [ProductReviewController::class, 'destroy'])->name('admin.reviews.destroy');
    Route::get('/super-admin/reports', AdminReportController::class)->name('admin.reports.index');
    Route::get('/super-admin/support', [SupportRequestController::class, 'adminIndex'])->name('admin.support.index');
    Route::get('/super-admin/newsletters', [NewsletterController::class, 'adminIndex'])->name('admin.newsletters.index');
    Route::get('/super-admin/newsletters/export', [NewsletterController::class, 'export'])->name('admin.newsletters.export');
    Route::get('/super-admin/settings', [SiteSettingController::class, 'edit'])->name('admin.settings.edit');
    Route::put('/super-admin/settings', [SiteSettingController::class, 'update'])->name('admin.settings.update');
    Route::get('/super-admin/about-page', [AboutPageController::class, 'edit'])->name('admin.about.edit');
    Route::put('/super-admin/about-page', [AboutPageController::class, 'update'])->name('admin.about.update');
    Route::get('/super-admin/faqs', [FaqController::class, 'index'])->name('admin.faqs.index');
    Route::post('/super-admin/faqs', [FaqController::class, 'store'])->name('admin.faqs.store');
    Route::put('/super-admin/faqs/{faq}', [FaqController::class, 'update'])->name('admin.faqs.update');
    Route::delete('/super-admin/faqs/{faq}', [FaqController::class, 'destroy'])->name('admin.faqs.destroy');
    Route::get('/super-admin/collaborators', [CollaborationPartnerController::class, 'index'])->name('admin.collaborators.index');
    Route::post('/super-admin/collaborators', [CollaborationPartnerController::class, 'store'])->name('admin.collaborators.store');
    Route::put('/super-admin/collaborators/{collaborator}', [CollaborationPartnerController::class, 'update'])->name('admin.collaborators.update');
    Route::delete('/super-admin/collaborators/{collaborator}', [CollaborationPartnerController::class, 'destroy'])->name('admin.collaborators.destroy');
    Route::get('/super-admin/soft-services', [SoftServiceController::class, 'index'])->name('admin.soft-services.index');
    Route::get('/super-admin/soft-services/{softService}', [SoftServiceController::class, 'edit'])->name('admin.soft-services.edit');
    Route::post('/super-admin/soft-services', [SoftServiceController::class, 'store'])->name('admin.soft-services.store');
    Route::put('/super-admin/soft-services/{softService}', [SoftServiceController::class, 'update'])->name('admin.soft-services.update');
    Route::delete('/super-admin/soft-services/{softService}', [SoftServiceController::class, 'destroy'])->name('admin.soft-services.destroy');
    Route::get('/super-admin/testimonials', [TestimonialController::class, 'index'])->name('admin.testimonials.index');
    Route::post('/super-admin/testimonials', [TestimonialController::class, 'store'])->name('admin.testimonials.store');
    Route::put('/super-admin/testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('admin.testimonials.update');
    Route::delete('/super-admin/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('admin.testimonials.destroy');
    Route::get('/super-admin/customer-stories', [AdminCustomerStoryController::class, 'index'])->name('admin.customer-stories.index');
    Route::post('/super-admin/customer-stories', [AdminCustomerStoryController::class, 'store'])->name('admin.customer-stories.store');
    Route::put('/super-admin/customer-stories/{customerStory:slug}', [AdminCustomerStoryController::class, 'update'])->name('admin.customer-stories.update');
    Route::delete('/super-admin/customer-stories/{customerStory:slug}', [AdminCustomerStoryController::class, 'destroy'])->name('admin.customer-stories.destroy');
    Route::get('/super-admin/home-hero', [HomeHeroController::class, 'index'])->name('admin.home-hero.index');
    Route::put('/super-admin/home-hero', [HomeHeroController::class, 'update'])->name('admin.home-hero.update');
    Route::post('/super-admin/home-hero/actions', [HomeHeroActionController::class, 'store'])->name('admin.home-hero.actions.store');
    Route::put('/super-admin/home-hero/actions/{action}', [HomeHeroActionController::class, 'update'])->name('admin.home-hero.actions.update');
    Route::delete('/super-admin/home-hero/actions/{action}', [HomeHeroActionController::class, 'destroy'])->name('admin.home-hero.actions.destroy');
    Route::post('/super-admin/home-hero/metrics', [HomeHeroMetricController::class, 'store'])->name('admin.home-hero.metrics.store');
    Route::put('/super-admin/home-hero/metrics/{metric}', [HomeHeroMetricController::class, 'update'])->name('admin.home-hero.metrics.update');
    Route::delete('/super-admin/home-hero/metrics/{metric}', [HomeHeroMetricController::class, 'destroy'])->name('admin.home-hero.metrics.destroy');
});
