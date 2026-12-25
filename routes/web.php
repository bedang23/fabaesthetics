<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SeoAdminController;
use App\Http\Controllers\LeadAdminController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CelebrityAdminController;
use App\Http\Controllers\LandingAdminController;
use App\Http\Controllers\LandingPageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Public URLs are kept identical to the previous site (/about, /contact-us,
| /services/{category}/{slug}, /blogs/{category}/{slug}, /landing-page) so
| existing rankings and backlinks carry over.
*/

//Admin Panel (login is public; everything else requires a logged-in admin)
Route::get('/admin',[AdminController::class,'index']);
Route::post('/admin/login',[AdminController::class,'doLogin'])->middleware('throttle:10,1'); // max 10 attempts a minute

Route::middleware('admin.auth')->group(function () {
    Route::get('/admin/dashboard',[AdminController::class,'dashboard']);
    Route::post('/admin/logout', [AdminController::class, 'logout']);
    Route::get('/admin/account', [AccountController::class, 'show']);
    Route::post('/admin/account', [AccountController::class, 'update'])->middleware('throttle:10,1');

    // Enquiries (leads)
    Route::get('/admin/contact',[LeadAdminController::class,'contacts']);
    Route::get('/admin/enquiryform',[LeadAdminController::class,'landing']);
    Route::get('/admin/leads/export',[AdminController::class,'exportleads']);
    Route::post('/admin/leads/{source}/bulk',[LeadAdminController::class,'bulk'])->whereIn('source', ['contacts', 'forms']);
    Route::post('/admin/leads/{source}/{id}',[LeadAdminController::class,'update'])->whereIn('source', ['contacts', 'forms'])->whereNumber('id');
    Route::post('/admin/leads/{source}/{id}/delete',[LeadAdminController::class,'destroy'])->whereIn('source', ['contacts', 'forms'])->whereNumber('id');

    //service
    Route::get('/admin/service/list',[AdminController::class,'servicelist']);
    Route::get('/admin/service/create',[AdminController::class,'servicecreate']);
    Route::post('/admin/service/create',[AdminController::class,'saveservice']);
    Route::get('/admin/service/edit/{id}',[AdminController::class,'serviceedit']);
    Route::post('/admin/service/update/{id}',[AdminController::class,'updateservice']);
    Route::post('/admin/service/delete/{id}',[AdminController::class,'deleteservice']); // POST + CSRF: a link must not be able to delete

    //Blog
    Route::get('/admin/blog/list',[AdminController::class,'bloglist']);
    Route::get('/admin/blog/create',[AdminController::class,'blogcreate']);
    Route::post('/admin/blog/create',[AdminController::class,'saveblog']);
    Route::get('/admin/blog/edit/{id}',[AdminController::class,'blogedit']);
    Route::post('/admin/blog/update/{id}',[AdminController::class,'updateblog']);
    Route::post('/admin/blog/delete/{id}',[AdminController::class,'deleteblog']);

    // Pillar landing pages: on/off switch
    Route::get('/admin/landing-pages',[LandingAdminController::class,'index']);
    Route::post('/admin/landing-pages/{key}',[LandingAdminController::class,'toggle'])->where('key', 'lp-[a-z0-9-]+');

    // Celebrities (home page)
    Route::get('/admin/celebrities',[CelebrityAdminController::class,'index']);
    Route::get('/admin/celebrities/create',[CelebrityAdminController::class,'create']);
    Route::post('/admin/celebrities',[CelebrityAdminController::class,'store']);
    Route::get('/admin/celebrities/{id}/edit',[CelebrityAdminController::class,'edit'])->whereNumber('id');
    Route::post('/admin/celebrities/{id}',[CelebrityAdminController::class,'update'])->whereNumber('id');
    Route::post('/admin/celebrities/{id}/toggle',[CelebrityAdminController::class,'toggle'])->whereNumber('id');
    Route::post('/admin/celebrities/{id}/delete',[CelebrityAdminController::class,'destroy'])->whereNumber('id');

    //SEO
    Route::get('/admin/seo',[SeoAdminController::class,'dashboard']);
    Route::post('/admin/seo/toggle',[SeoAdminController::class,'toggle']);
    Route::post('/admin/seo/site-index',[SeoAdminController::class,'siteIndex']);
    Route::redirect('/admin/seo/pages', '/admin/seo');
    Route::get('/admin/seo/pages/{key}',[SeoAdminController::class,'editPage']);
    Route::post('/admin/seo/pages/{key}',[SeoAdminController::class,'savePage']);
    Route::get('/admin/seo/redirects',[SeoAdminController::class,'redirects']);
    Route::post('/admin/seo/redirects',[SeoAdminController::class,'saveRedirect']);
    Route::post('/admin/seo/redirects/{id}/delete',[SeoAdminController::class,'deleteRedirect']);
});


//Frontend
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('contact-us', [FrontendController::class, 'contact'])->name('contact');
Route::post('contact-us', [FrontendController::class, 'contactsubmit'])->name('contact.submit');

// Treatments: hub, concern groups, and the existing detail URLs
Route::get('/services', [FrontendController::class, 'services'])->name('services');
Route::get('/services/{group}', [FrontendController::class, 'serviceGroup'])->name('service.group');
Route::get('/services/{category}/{slug}', [FrontendController::class, 'show'])->name('service.show');

// Blog
Route::get('/blogs', [FrontendController::class, 'blogList'])->name('blog.list');
Route::get('/blogs/{category}', [FrontendController::class, 'blogList'])->name('blog.category');
Route::get('/blogs/{category}/{slug}', [FrontendController::class, 'showblog'])->name('blog.show');

//Landing Page (Google Ads)
Route::get('landing-page',[FrontendController::class, 'landingpage'])->name('landing');
Route::post('landingpageformdata', [FrontendController::class, 'landingpageformsubmit'])->name('landingpageform.submit');
Route::get('/form-success', [FrontendController::class, 'formSuccess'])->name('form.success');

// SEO plumbing
Route::get('/sitemap.xml', [FrontendController::class, 'sitemap']);
Route::get('/robots.txt', [FrontendController::class, 'robots']);

// Retired URLs from the previous site
Route::permanentRedirect('/new-home', '/');
Route::permanentRedirect('/service', '/services');
Route::permanentRedirect('/home', '/');

// Pillar landing pages (config/landing.php) — 404 until switched on in Admin → Landing pages
Route::get('{pillar}', [LandingPageController::class, 'show'])
    ->where('pillar', implode('|', array_map('preg_quote', \App\Support\LandingPages::slugs())) ?: 'no-landing-pages')
    ->name('pillar');

Route::fallback([FrontendController::class, 'fallback']);
