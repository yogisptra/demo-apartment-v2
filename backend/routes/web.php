<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

// Public Landing, Unit Detail Pages & SEO Technical Endpoints
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/residences/{slug}', [LandingController::class, 'index'])->name('residence.detail');
Route::get('/sitemap.xml', [LandingController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [LandingController::class, 'robots'])->name('robots');

// Public Form Endpoints (alias for form posts)
Route::post('/enquiry', [LandingController::class, 'storeEnquiry'])->name('enquiry.store');
Route::post('/newsletter', [LandingController::class, 'storeNewsletter'])->name('newsletter.store');

// Admin Authentication
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'loginForm'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

    // Authenticated Admin CMS Routes
    Route::middleware('auth')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        // Hero 3 Slides & Sky Banner
        Route::get('/hero', [AdminController::class, 'hero'])->name('admin.hero');
        Route::post('/hero/copy', [AdminController::class, 'updateHeroCopy'])->name('admin.hero.copy');
        Route::post('/hero/banner', [AdminController::class, 'updateBannerCopy'])->name('admin.hero.banner');
        Route::post('/hero/slides', [AdminController::class, 'storeHeroSlide'])->name('admin.hero.slides.store');
        Route::put('/hero/slides/{id}', [AdminController::class, 'updateHeroSlide'])->name('admin.hero.slides.update');
        Route::delete('/hero/slides/{id}', [AdminController::class, 'destroyHeroSlide'])->name('admin.hero.slides.destroy');

        // Residence Units & Curated Portfolio
        Route::get('/units', [AdminController::class, 'units'])->name('admin.units');
        Route::post('/units/copy', [AdminController::class, 'updatePortfolioCopy'])->name('admin.units.copy');
        Route::post('/units', [AdminController::class, 'storeUnit'])->name('admin.units.store');
        Route::get('/units/{id}/edit', [AdminController::class, 'editUnit'])->name('admin.units.edit');
        Route::put('/units/{id}', [AdminController::class, 'updateUnit'])->name('admin.units.update');
        Route::post('/units/{id}/toggle-featured', [AdminController::class, 'toggleUnitFeatured'])->name('admin.units.toggle-featured');
        Route::delete('/units/{id}', [AdminController::class, 'destroyUnit'])->name('admin.units.destroy');
        Route::post('/units/{id}/photos', [AdminController::class, 'storeUnitPhoto'])->name('admin.units.photos.store');
        Route::delete('/unit-photos/{photoId}', [AdminController::class, 'destroyUnitPhoto'])->name('admin.units.photos.destroy');
        Route::post('/units/{id}/floorplans', [AdminController::class, 'storeFloorPlan'])->name('admin.units.floorplans.store');
        Route::delete('/floorplans/{fpId}', [AdminController::class, 'destroyFloorPlan'])->name('admin.units.floorplans.destroy');

        // Sanctuary Facilities & Location / Transit Accessibility
        Route::get('/sanctuary', [AdminController::class, 'sanctuary'])->name('admin.sanctuary');
        Route::post('/sanctuary/copy', [AdminController::class, 'updateSanctuaryCopy'])->name('admin.sanctuary.copy');
        Route::post('/sanctuary/location', [AdminController::class, 'updateLocationSection'])->name('admin.sanctuary.location');
        Route::post('/sanctuary/facilities', [AdminController::class, 'storeFacility'])->name('admin.sanctuary.facilities.store');
        Route::put('/sanctuary/facilities/{id}', [AdminController::class, 'updateFacility'])->name('admin.sanctuary.facilities.update');
        Route::delete('/sanctuary/facilities/{id}', [AdminController::class, 'destroyFacility'])->name('admin.sanctuary.facilities.destroy');
        Route::post('/sanctuary/transits', [AdminController::class, 'storeTransit'])->name('admin.sanctuary.transits.store');
        Route::put('/sanctuary/transits/{id}', [AdminController::class, 'updateTransit'])->name('admin.sanctuary.transits.update');
        Route::delete('/sanctuary/transits/{id}', [AdminController::class, 'destroyTransit'])->name('admin.sanctuary.transits.destroy');

        // Personal Advisory, Developers & Design Consortium
        Route::get('/advisory', [AdminController::class, 'advisory'])->name('admin.advisory');
        Route::post('/advisory/copy', [AdminController::class, 'updateAdvisoryCopy'])->name('admin.advisory.copy');
        Route::post('/advisory/pillars', [AdminController::class, 'storePillar'])->name('admin.advisory.pillars.store');
        Route::put('/advisory/pillars/{id}', [AdminController::class, 'updatePillar'])->name('admin.advisory.pillars.update');
        Route::delete('/advisory/pillars/{id}', [AdminController::class, 'destroyPillar'])->name('admin.advisory.pillars.destroy');
        Route::post('/advisory/partners', [AdminController::class, 'storePartner'])->name('admin.advisory.partners.store');
        Route::delete('/advisory/partners/{id}', [AdminController::class, 'destroyPartner'])->name('admin.advisory.partners.destroy');
        Route::post('/advisory/consultants', [AdminController::class, 'storeConsultant'])->name('admin.advisory.consultants.store');
        Route::put('/advisory/consultants/{id}', [AdminController::class, 'updateConsultant'])->name('admin.advisory.consultants.update');
        Route::delete('/advisory/consultants/{id}', [AdminController::class, 'destroyConsultant'])->name('admin.advisory.consultants.destroy');

        // Leads & Inquiries CRM
        Route::get('/leads', [AdminController::class, 'leads'])->name('admin.leads');
        Route::get('/leads/export', [AdminController::class, 'exportLeadsCsv'])->name('admin.leads.export');
        Route::put('/leads/{id}', [AdminController::class, 'updateLead'])->name('admin.leads.update');
        Route::delete('/leads/{id}', [AdminController::class, 'destroyLead'])->name('admin.leads.destroy');

        // Newsletter Subscribers
        Route::get('/subscribers', [AdminController::class, 'subscribers'])->name('admin.subscribers');
        Route::get('/subscribers/export', [AdminController::class, 'exportSubscribersCsv'])->name('admin.subscribers.export');
        Route::delete('/subscribers/{id}', [AdminController::class, 'destroySubscriber'])->name('admin.subscribers.destroy');

        // Dedicated SEO Manager
        Route::get('/seo', [AdminController::class, 'seo'])->name('admin.seo');
        Route::post('/seo', [AdminController::class, 'updateSeo'])->name('admin.seo.update');

        // Site, Brand & Contact Settings
        Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');

        // Profile & Password
        Route::get('/profile', [AdminController::class, 'profile'])->name('admin.profile');
        Route::post('/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
    });
});
