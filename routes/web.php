<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SeoAdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Public URLs are kept identical to the previous site (/about, /contact-us,
| /services/{category}/{slug}, /blogs/{category}/{slug}, /landing-page) so
| existing rankings and backlinks carry over.
*/

//Admin Panel
Route::get('/admin',[AdminController::class,'index']);
Route::post('/admin/login',[AdminController::class,'doLogin'])->middleware('throttle:10,1'); // max 10 attempts a minute
Route::get('/admin/dashboard',[AdminController::class,'dashboard']);
Route::post('/admin/logout', [AdminController::class, 'logout']);
Route::get('/admin/contact',[AdminController::class,'contact']);
Route::get('/admin/enquiryform',[AdminController::class,'enquiryform']);
Route::get('/admin/leads/export',[AdminController::class,'exportleads']);

//service
Route::get('/admin/service/list',[AdminController::class,'servicelist']);
Route::get('/admin/service/create',[AdminController::class,'servicecreate']);
Route::post('/admin/service/create',[AdminController::class,'saveservice']);
Route::get('/admin/service/edit/{id}',[AdminController::class,'serviceedit']);
Route::post('/admin/service/update/{id}',[AdminController::class,'updateservice']);
Route::get('/admin/service/delete/{id}',[AdminController::class,'deleteservice']);

//Blog
Route::get('/admin/blog/list',[AdminController::class,'bloglist']);
Route::get('/admin/blog/create',[AdminController::class,'blogcreate']);
Route::post('/admin/blog/create',[AdminController::class,'saveblog']);
Route::get('/admin/blog/edit/{id}',[AdminController::class,'blogedit']);
Route::post('/admin/blog/update/{id}',[AdminController::class,'updateblog']);
Route::get('/admin/blog/delete/{id}',[AdminController::class,'deleteblog']);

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

Route::fallback([FrontendController::class, 'fallback']);
