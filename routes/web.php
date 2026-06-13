<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Site_setting;
use App\Models\SocialLink;
use App\Models\AboutSection;
use Illuminate\Auth\Events\Verified;
use App\Models\PlanCategory;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// Admin login routes
Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->group(function () {
    Route::get('/login', 'AuthController@showLogin')->name('admin.login');
    Route::post('/login', 'AuthController@login')->name('admin.login.submit');
});

Route::prefix('admin')->namespace('App\Http\Controllers\Admin')->middleware('auth')->group(function() {
Route::get('/dashboard','DashboardController@dashboard')->name('admin.dashboard');
    Route::resource('permission', 'PermissionController');
    Route::resource('role','RoleController');
    Route::resource('user', 'UserController');
    Route::any('profileStore','UserController@profileStore')->name('admin.profile.password.store');
    Route::get('profile','UserController@profile')->name('admin.profile');
    Route::patch('users/status/{id}','UserController@changeStatus')->name('user.status');

    Route::get('hero-section/edit', 'HeroSectionController@edit')->name('hero.edit');
    Route::post('hero-section/update', 'HeroSectionController@update')->name('hero.update');

    Route::get('legals/edit', 'legalsController@legalPage')->name('legals.edit');
    Route::post('legals/update', 'legalsController@saveLegal')->name('legals.update');
    Route::post('legals/add', 'legalsController@addItem')->name('legals.add');
    Route::post('/legals/update/{id}','legalsController@update')->name('legals.update');
    Route::delete('legals/delete/{id}', 'legalsController@delete')->name('legals.delete');

    Route::post('/legals/saveLegal','legalsController@saveLegal')->name('legals.saveLegal');
    Route::resource('referrals', 'ReferralController');


// Route::get('/admin/legal', [AdminController::class,'legalPage']);
// Route::post('/admin/legal/save', [AdminController::class,'saveLegal']);
// Route::post('/admin/legal/add', [AdminController::class,'addItem']);

    Route::resource('partner', 'PartnersController');
    Route::resource('benefit', 'BenefitItemController');
    Route::resource('service', 'ServiceController');
    Route::resource('faq', 'FaqController');
    Route::resource('plan-category', 'PlanCategoryController');


    Route::get('header_product/edit', 'PlanCategoryController@header_product_edit')->name('header_product.edit');
    Route::post('header_product/update', 'PlanCategoryController@header_product_update')->name('header_product.update');


    Route::resource('plan', 'PlanController');


    Route::get('send-mails/edit', 'SendmailsController@edit')->name('sendmails.edit');
    Route::post('send-mails/update', 'SendmailsController@update')->name('sendmails.update');


    Route::get('about-section/edit', 'AboutSectionController@edit')->name('about.edit');
    Route::post('about-section/update', 'AboutSectionController@update')->name('about.update');




    Route::get('admin', 'UserController@adminIndex')->name('admin.index');



    Route::get('site_settings/edit', 'Site_settingsController@edit')->name('site_settings.edit');
    Route::post('site_settings/update', 'Site_settingsController@update')->name('site_settings.update');

    Route::resource('learnings', 'LearningController');

    Route::resource('social-links', 'SocialLinkController');
    Route::resource('messages', 'MessagesController');
    Route::get('video', 'VideoController@edit')->name('video.edit');
    Route::post('video', 'VideoController@update')->name('video.update');
    Route::any('logout','DashboardController@logout')->name('admin.logout');



    Route::post('/save-tradingview', 'UserController@saveTradingView')->middleware('auth')->name('save.tradingview');
    Route::get('risk', 'RiskSectionController@editRisk')->name('risk.edit');
    Route::post('risk', 'RiskSectionController@updateRisk')->name('risk.update');
    Route::resource('promo', 'PromoBannerController');

    Route::resource('terms', 'TermController');
    Route::resource('privacys', 'PrivacyController');


Route::get('/trial-requests', 'UserController@trialRequests')->name('trial.requests');
Route::get('/aproved-requests', 'UserController@aprovedRequests')->name('aproved.requests');


Route::post('/trial/{id}/approve', 'UserController@approveTrial')->name('trial.approve');
Route::post('/trial/{id}/reject', 'UserController@rejectTrial')->name('trial.reject');



Route::post('/send-filtered-email', 'UserController@sendFilteredEmail')->name('send.filtered.email');
});

//website


Route::prefix('')->namespace('App\Http\Controllers\Website')->group(function() {

        Route::middleware(['auth', 'verified'])->group(function () {



        });
    Route::get('/','HomeController@index')->name('front.index');
    Route::get('/about','HomeController@about')->name('about.front');
    Route::get('/products','HomeController@products')->name('products.front');
    Route::get('/learnings','HomeController@learnings')->name('learnings.front');
    Route::get('/faqs','HomeController@faq')->name('faqs.front');
    Route::get('/contact','HomeController@contact')->name('contact.front');
    Route::post('/contact', 'HomeController@message')->name('contact.message');
    Route::get('/terms','HomeController@terms')->name('terms.front');
    Route::get('/privacys','HomeController@privacys')->name('privacys.front');
    Route::get('/risks','HomeController@risks')->name('risks.front');
    Route::get('/get-lessons/{category_id}', 'HomeController@getLessons');
    Route::get('/locale/{locale}', function ($locale) {
        if (in_array($locale, ['en', 'ar', 'zh'])) {
            session(['locale' => $locale]);
        }

        return redirect()->back();
    })->name('change.language');
    Route::get('signup', 'UserAuthController@showSignup')->name('showSignup');
    Route::post('/signup', 'UserAuthController@StoreSignup')->name('store.submit.user');

    Route::get('login', 'UserAuthController@showLogin')->name('showLogin');
    Route::post('/login', 'UserAuthController@Storelogin')->name('login.submit.user');
    Route::get('/profile', 'UserAuthController@profileSite')->name('profileSite');

    Route::put('/profile/update', 'UserAuthController@update')->name('profile.update');
    Route::post('/subscribe-user', 'UserAuthController@subscribeUser')->middleware('auth')->name('subscribe.user');
    Route::get('/auth/google/redirect', [GoogleController::class, 'redirectToGoogle'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.callback');


    Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', 'UserAuthController@profileSite')->name('profileSite');

    Route::put('/profile/update', 'UserAuthController@update')->name('profile.update');
    Route::post('/subscribe-user', 'UserAuthController@subscribeUser')->middleware('auth')->name('subscribe.user');

    Route::get('/details_learnings/{id}','HomeController@detailsLearnings')->name('detailsLearnings');

        Route::get('/complete-profile', [ProfileController::class, 'completeProfile'])->name('profile.complete');
        Route::post('/complete-profile', [ProfileController::class, 'storeCompleteProfile'])->name('profile.complete.store');
    });


    Route::get('/email/verify', function () {

        $settings = Site_setting::first();
        $socialLinks = SocialLink::where('is_active', 1)->orderBy('sort')->get();
        $about = AboutSection::first();
        $locale = app()->getLocale();
        $plans = PlanCategory::get();

        return view('auth.verify-email', compact('settings', 'socialLinks', 'about','locale','plans'));

    })->middleware('auth')->name('verification.notice');



    Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {
        $user = User::findOrFail($id);
    
        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            abort(403, 'Invalid verification link.');
        }
        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }
    
        return redirect()->route('showLogin')->with('success', 'Email verified successfully. You can login now.');
    })->middleware(['signed'])->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('message', 'Verification link sent!');
    })->middleware(['auth', 'throttle:6,1'])->name('verification.send');

    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/');
    })->name('logout');


});
