<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MainController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CalculatorController;
use App\Models\CustomRoute;


Route::group(['middleware' => 'web'],function(){

	Route::get('/', [MainController::class, 'showWelcome'])->name('welcome');

	// "Blog" was renamed to "News Explorer" (English-only): keep old EN/DE links working (301).
	// German slugs still resolve: showNewsExplorerDetail also matches slug_de.
	Route::get('/en/blog/{slug?}', fn ($slug = null) => redirect('/news-explorer'.($slug ? '/'.$slug : ''), 301));
	Route::get('/de/blog-de/{slug?}', fn ($slug = null) => redirect('/news-explorer'.($slug ? '/'.$slug : ''), 301));

	Route::get('/sitemap.xml', [MainController::class,'sitemap'])->name('sitemap');

	Route::get('/llms.txt', [MainController::class,'llmsTxt'])->name('llms-txt');

	Route::get('/calculator', [CalculatorController::class,'showCalculator'])->name('calculator');

	Route::get('/calculator-result', [CalculatorController::class,'showCalculatorResult'])->name('calculator-result');

	Route::get('/news-explorer', [MainController::class,'showNewsExplorer'])->name('news-explorer');

	Route::get('/news-explorer/{slug}', [MainController::class,'showNewsExplorerDetail'])->name('single-news');

	Route::get('/facts-hub', [MainController::class,'showFactsHub'])->name('facts-hub');

	Route::get('/facts-hub/{slug}', [MainController::class,'showFactsHubDetail'])->name('single-fact');

	Route::get('/press-releases', [MainController::class,'showPressReleases'])->name('press-releases');

	Route::get('/press-releases/{slug}', [MainController::class,'showPressReleaseDetail'])->name('single-press-release');

	Route::get('/faq', [MainController::class,'showFaq'])->name('faq');

	Route::get('/contact', [MainController::class,'showContact'])->name('contact');

	Route::get('/professorship', [MainController::class,'showProfessorship'])->name('professorship');

	Route::get('/legal', [MainController::class,'showLegal'])->name('legal');

	Route::get('/privacy-policy', [MainController::class,'showPrivacyPolicy'])->name('privacy-policy');

	Route::get('/imprint', [MainController::class,'showImprint'])->name('imprint');

	Route::get('/accessibility', [MainController::class,'showAccessibility'])->name('accessibility');

	Route::get('/terms-of-use', [MainController::class,'showTermsOfUse'])->name('terms-of-use');

	Route::get('/programs/{slug}', [MainController::class,'showSingleProgram'])->name('program');

	Route::get('/doctoral-programs', [MainController::class,'showAllPrograms'])->name('programs');

    
    // Public post routes
    Route::post('/accept-cookies', [MainController::class,'acceptCookies'])->name('accept-cookies');

	Route::post('/custom-cookies', [MainController::class,'customCookies'])->name('custom-cookies');

	Route::post('/change-language/{lang}',[MainController::class, 'changeLanguage'])->name('change-language');

	Route::post('/check-chance',[CalculatorController::class,'checkChance'])->name('check-chances');
	
	Route::post('/send-email',[MainController::class,'sendEmail'])->name('send-email');


});
