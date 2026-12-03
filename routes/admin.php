<?php
	use App\Http\Controllers\AdminController;
	use App\Http\Controllers\AdminNewsController;
	use App\Http\Controllers\AdminFactsController;
	use App\Http\Controllers\AdminPressReleasesController;
	use App\Http\Controllers\AdminSiteFilesController;

	////Admin routes
	Route::get('/login',[AdminController::class,'adminLogin'])->name('login');

	Route::post('/login-post',[AdminController::class,'postLogin'])->middleware('throttle:10,1')->name('login-post');

	//Login step 2: 6-digit PIN sent by email
	Route::get('/login/verify',[AdminController::class,'loginPinForm'])->name('login-pin');

	Route::post('/login/verify',[AdminController::class,'verifyLoginPin'])->middleware('throttle:10,1')->name('login-pin-post');

	Route::post('/login/verify/resend',[AdminController::class,'resendLoginPin'])->middleware('throttle:3,1')->name('login-pin-resend');

	//Forgot / reset password
	Route::get('/forgot-password',[AdminController::class,'forgotPassword'])->name('password.request');

	Route::post('/forgot-password',[AdminController::class,'sendResetLink'])->middleware('throttle:6,1')->name('password.email');

	Route::get('/reset-password/{token}',[AdminController::class,'resetPasswordForm'])->name('password.reset');

	Route::post('/reset-password',[AdminController::class,'resetPassword'])->middleware('throttle:6,1')->name('password.update');

	Route::post('/logout',[AdminController::class,'logout'])->name('logout');

	//Everything below requires a logged-in admin
	Route::middleware('auth')->group(function () {

		Route::get('/admin/dashboard',[AdminController::class,'adminDashboard'])->name('dashboard');

		//Programs
		Route::get('/admin/programs',[AdminController::class,'adminPrograms'])->name('admin-programs');

		Route::get('/admin/program/edit/{program_id}',[AdminController::class,'adminEditProgram'])->name('admin-edit-program');

		Route::post('/admin/programs/create',[AdminController::class,'addProgram'])->name('add-program');

		Route::post('/admin/program/edit/{id}',[AdminController::class,'editProgram'])->name('edit-program');

		Route::post('/admin/program/delete/{id}',[AdminController::class,'deleteProgram'])->name('delete-program');

		//Testimonials
		Route::post('/admin/testimonial/create',[AdminController::class,'createTestimonial'])->name('create-testimonial');

		Route::post('/admin/testimonial/delete/{testimonial_id}',[AdminController::class,'deleteTestimonial'])->name('delete-testimonial');

		//Calculator
		Route::get('/admin/calculator',[AdminController::class,'adminCalculator'])->name('admin-calculator');

		//Professorship
		Route::get('/admin/professorship',[AdminController::class,'adminProfessorship'])->name('admin-professorship');

		//Legal Situation
		Route::get('/admin/legal',[AdminController::class,'adminLegal'])->name('admin-legal');

		//News Explorer (articles built from typed sections)
		Route::get('/admin/news',[AdminNewsController::class,'index'])->name('admin-news');

		Route::get('/admin/news/create',[AdminNewsController::class,'create'])->name('admin-news-create');

		Route::post('/admin/news/create',[AdminNewsController::class,'store'])->name('create-news');

		Route::get('/admin/news/edit/{id}',[AdminNewsController::class,'edit'])->name('edit-single-news');

		Route::post('/admin/news/edit/{id}',[AdminNewsController::class,'update'])->name('edit-news');

		Route::post('/admin/news/delete/{id}',[AdminNewsController::class,'destroy'])->name('delete-news');

		//News Categories
		Route::get('/admin/news/categories',[AdminController::class,'adminNewsCategories'])->name('admin-news-categories');

		Route::post('/admin/news/category/create',[AdminController::class,'createNewsCategory'])->name('news-category-create');

		Route::post('/admin/news/category/edit/{category_id}',[AdminController::class,'editNewsCategory'])->name('news-category-edit');

		Route::post('/admin/news/category/delete/{category_id}',[AdminController::class,'deleteNewsCategory'])->name('news-category-delete');

		//Facts Hub (articles built from typed sections) + Fact Categories
		Route::get('/admin/facts',[AdminFactsController::class,'index'])->name('admin-facts');

		Route::get('/admin/facts/create',[AdminFactsController::class,'create'])->name('admin-facts-create');

		Route::post('/admin/facts/create',[AdminFactsController::class,'store'])->name('create-fact');

		Route::get('/admin/facts/edit/{id}',[AdminFactsController::class,'edit'])->name('edit-single-fact');

		Route::post('/admin/facts/edit/{id}',[AdminFactsController::class,'update'])->name('edit-fact');

		Route::post('/admin/facts/delete/{id}',[AdminFactsController::class,'destroy'])->name('delete-fact');

		Route::get('/admin/facts/categories',[AdminController::class,'adminFactCategories'])->name('admin-fact-categories');

		Route::post('/admin/facts/category/create',[AdminController::class,'createFactCategory'])->name('fact-category-create');

		Route::post('/admin/facts/category/edit/{category_id}',[AdminController::class,'editFactCategory'])->name('fact-category-edit');

		Route::post('/admin/facts/category/delete/{category_id}',[AdminController::class,'deleteFactCategory'])->name('fact-category-delete');

		//Press Releases (articles built from typed sections) + Press Release Categories
		Route::get('/admin/press-releases',[AdminPressReleasesController::class,'index'])->name('admin-press-releases');

		Route::get('/admin/press-releases/create',[AdminPressReleasesController::class,'create'])->name('admin-press-releases-create');

		Route::post('/admin/press-releases/create',[AdminPressReleasesController::class,'store'])->name('create-press-release');

		Route::get('/admin/press-releases/edit/{id}',[AdminPressReleasesController::class,'edit'])->name('edit-single-press-release');

		Route::post('/admin/press-releases/edit/{id}',[AdminPressReleasesController::class,'update'])->name('edit-press-release');

		Route::post('/admin/press-releases/delete/{id}',[AdminPressReleasesController::class,'destroy'])->name('delete-press-release');

		Route::get('/admin/press-releases/categories',[AdminController::class,'adminPressReleaseCategories'])->name('admin-press-release-categories');

		Route::post('/admin/press-releases/category/create',[AdminController::class,'createPressReleaseCategory'])->name('press-release-category-create');

		Route::post('/admin/press-releases/category/edit/{category_id}',[AdminController::class,'editPressReleaseCategory'])->name('press-release-category-edit');

		Route::post('/admin/press-releases/category/delete/{category_id}',[AdminController::class,'deletePressReleaseCategory'])->name('press-release-category-delete');

		//FAQ
		Route::get('/admin/faq',[AdminController::class,'adminFaq'])->name('admin-faq');

		Route::post('/admin/faq/create',[AdminController::class,'addFaq'])->name('add-faq');

		Route::post('/admin/faq/edit/{faq_id}',[AdminController::class,'editFaq'])->name('edit-faq');

		Route::delete('/admin/faq/delete',[AdminController::class,'deleteFaq'])->name('delete-faq');

		//Legal Texts
		Route::get('/admin/legal/texts',[AdminController::class,'adminLegalTexts'])->name('admin-legal-texts');

		Route::post('/change/text',[AdminController::class,'changeText'])->name('change-text');

		//Metadata
		Route::get('/admin/meta/texts',[AdminController::class,'showMetaTexts'])->name('admin-meta-texts');

		Route::post('/admin/meta/save',[AdminController::class,'saveMetaTexts'])->name('save-meta-text');

		//llms.txt
		Route::get('/admin/llms-txt',[AdminSiteFilesController::class,'editLlms'])->name('admin-llms-txt');

		Route::post('/admin/llms-txt',[AdminSiteFilesController::class,'saveLlms'])->name('save-llms-txt');

		Route::post('/admin/llms-txt/reset',[AdminSiteFilesController::class,'resetLlms'])->name('reset-llms-txt');

		//Password Changes
		Route::get('/admin/password',[AdminController::class,'changePassword'])->name('admin-password');

		Route::post('/admin/password/change',[AdminController::class,'changePasswordPost'])->name('change-password-post');
	});
