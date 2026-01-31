<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticlesController;
use App\Http\Controllers\PodcastsController;
use App\Http\Controllers\InterviewsController;
use App\Http\Controllers\StartupDirectoryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\SiteController;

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

Route::get('/', function () {
    return view('welcome');
});

// Home
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Articles
Route::get('/articles', [ArticlesController::class, 'index'])->name('articles.index');
Route::get('/articles/{slug}', [ArticlesController::class, 'show'])->name('articles.show');
Route::get('/articles/category/{category}', [ArticlesController::class, 'category'])->name('articles.category');

// Podcasts - ПРАВИЛЬНИЙ ПОРЯДОК!
Route::get('/podcasts', [PodcastsController::class, 'index'])->name('podcasts.index');
Route::get('/podcasts/featured', [PodcastsController::class, 'featured'])->name('podcasts.featured');
Route::get('/podcasts/trending', [PodcastsController::class, 'trending'])->name('podcasts.trending');
Route::get('/podcasts/all', [PodcastsController::class, 'all'])->name('podcasts.all');
Route::get('/podcasts/category/{category}', [PodcastsController::class, 'category'])->name('podcasts.category');
// Динамічний роут ОСТАННІМ!
Route::get('/podcasts/{slug}', [PodcastsController::class, 'show'])->name('podcasts.show');

// Interviews
Route::get('/founder-interviews', [InterviewsController::class, 'index'])->name('founder-interviews.index');
Route::get('/founder-interviews/{slug}', [InterviewsController::class, 'show'])->name('founder-interviews.show');
Route::get('/founder-interviews/category/{category}', [InterviewsController::class, 'category'])->name('founder-interviews.category');

// Startup Directory
Route::get('/startup-directory', [StartupDirectoryController::class, 'index'])->name('startup-directory.index');
Route::get('/startup-directory/{slug}', [StartupDirectoryController::class, 'show'])->name('startup-directory.show');
Route::get('/startup-directory/industry/{industry}', [StartupDirectoryController::class, 'industry'])->name('startup-directory.industry');
Route::get('/startup-directory/stage/{stage}', [StartupDirectoryController::class, 'stage'])->name('startup-directory.stage');

// Sitemap & Additional Pages
Route::get('/sitemap', [SiteController::class, 'sitemap'])->name('sitemap');
Route::get('/tour', [SiteController::class, 'tour'])->name('tour');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/online-startup-accelerator', [SiteController::class, 'accelerator'])->name('accelerator');
Route::get('/investor-matching', [SiteController::class, 'investorMatching'])->name('investor-matching');
Route::get('/investor-database', [SiteController::class, 'investorDatabase'])->name('investor-database');
Route::get('/funding-resources', [SiteController::class, 'fundingResources'])->name('funding-resources');
Route::get('/perks', [SiteController::class, 'perks'])->name('perks');
Route::get('/answers', [SiteController::class, 'answers'])->name('answers');
Route::get('/unlock-everything', [SiteController::class, 'unlock'])->name('unlock');
Route::get('/events', [SiteController::class, 'events'])->name("events.index");
Route::get('/workshops', [SiteController::class, 'workshops'])->name('workshops');
Route::get('/group-meetings', [SiteController::class, 'groupMeetings'])->name('group-meetings');
Route::get('/get-started', [SiteController::class, 'getStarted'])->name('get-started');

// Authentication Routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Registration Routes
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

// Password Reset Routes
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

// Courses
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{id}', [CourseController::class, 'show'])->name('courses.show');
Route::post('/courses/mark-lesson-completed', [CourseController::class, 'markLessonCompleted'])->name('courses.mark-lesson-completed');
Route::post('/courses/mark-all-completed', [CourseController::class, 'markAllCompleted'])->name('courses.mark-all-completed');

// Other Pages (Coming Soon)
Route::get('/videos', function () {
    return view('videos.index');
})->name('videos.index');

// Events Additional Routes
Route::get('/events/{slug}', [App\Http\Controllers\EventController::class, 'show'])->name('events.show');
Route::get('/events/category/{category}', [App\Http\Controllers\EventController::class, 'category'])->name('events.category');
Route::post('/events/{id}/register', [App\Http\Controllers\EventController::class, 'register'])->name('events.register')->middleware('auth');
Route::post('/events/{id}/cancel', [App\Http\Controllers\EventController::class, 'cancelRegistration'])->name('events.cancel');
Route::get('/events/{id}/calendar', [App\Http\Controllers\EventController::class, 'addToCalendar'])->name('events.calendar');
Route::get('/my-events', [App\Http\Controllers\EventController::class, 'myEvents'])->name('events.my-events')->middleware('auth');

// Profile Routes
Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit')->middleware('auth');
Route::post('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update')->middleware('auth');

// Support Pages
Route::get('/support', [SiteController::class, 'support'])->name('support');
Route::get('/membership-plans', [SiteController::class, 'membershipPlans'])->name('membership-plans');
Route::get('/terms-of-service', [SiteController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [SiteController::class, 'privacy'])->name('privacy');
Route::get('/help-articles', [SiteController::class, 'helpArticles'])->name('help-articles');
Route::get('/email-setup', [SiteController::class, 'emailSetup'])->name('email-setup');
// Perks Partners Page
Route::get('/perks/partners', [SiteController::class, 'perksPartners'])->name('perks.partners');

// Members Routes
Route::prefix('members')->group(function () {
    Route::get('/', [App\Http\Controllers\MembersController::class, 'index'])->name('members.index');
    Route::get('/matching', [App\Http\Controllers\MembersController::class, 'matching'])->name('members.matching');
    Route::get('/directory', [App\Http\Controllers\MembersController::class, 'directory'])->name('members.directory');
    Route::get('/experts', [App\Http\Controllers\MembersController::class, 'experts'])->name('members.experts');
    Route::get('/saved-matches', [App\Http\Controllers\MembersController::class, 'savedMatches'])->name('members.saved-matches');
    Route::get('/perks', [App\Http\Controllers\MembersController::class, 'perks'])->name('members.perks');
});
// Answers (Q&A Forum)
Route::get('/answers', [SiteController::class, 'answers'])->name('answers');

// Funding Routes
Route::prefix('funding')->group(function () {
    Route::get('/', [App\Http\Controllers\FundingController::class, 'index'])->name('funding.index');
    Route::get('/investor-matching', [App\Http\Controllers\FundingController::class, 'investorMatching'])->name('funding.investor-matching');
    Route::get('/investor-database', [App\Http\Controllers\FundingController::class, 'investorDatabase'])->name('funding.investor-database');
    Route::get('/resources', [App\Http\Controllers\FundingController::class, 'resources'])->name('funding.resources');
    Route::get('/answers', [App\Http\Controllers\FundingController::class, 'answers'])->name('funding.answers');
});

// Add begin course route
Route::get('/courses/{id}/begin', [CourseController::class, 'begin'])->name('courses.begin');

// Lesson route
Route::get('/courses/{id}/lessons/{lessonId}', [CourseController::class, 'lesson'])->name('courses.lesson');

// Newsletter
Route::post('/newsletter/subscribe', function (\Illuminate\Http\Request $request) {
    // In a real app, you would save to database and send confirmation
    return back()->with('success', 'Thanks for subscribing! Check your email to confirm.');
})->name('newsletter.subscribe');

// Contact form
Route::post('/contact', function (\Illuminate\Http\Request $request) {
    // In a real app, you would process the contact form
    return back()->with('success', 'Thanks for your message! We\'ll get back to you soon.');
})->name('contact.submit');

// Dashboard (if user is logged in)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
    
    Route::get('/bookmarks', function () {
        return view('bookmarks');
    })->name('bookmarks');
});

// Resource routes for other sections - ВИДАЛИТИ ДУБЛІКАТИ!
// Route::get('/courses', [App\Http\Controllers\CourseController::class, 'index'])->name('courses.index');
// Route::get('/courses/{slug}', [App\Http\Controllers\CourseController::class, 'show'])->name('courses.show');
// ВИДАЛИТИ ДУБЛІКАТИ ДЛЯ PODCASTS:
// Route::get('/podcasts', [App\Http\Controllers\PodcastsController::class, 'index'])->name('podcasts.index');
// Route::get('/podcasts/{slug}', [App\Http\Controllers\PodcastsController::class, 'show'])->name('podcasts.show');
Route::get('/founder-interviews', [App\Http\Controllers\InterviewsController::class, 'index'])->name('founder-interviews.index');
Route::get('/founder-interviews/{slug}', [App\Http\Controllers\InterviewsController::class, 'show'])->name('founder-interviews.show');
Route::get('/events', [App\Http\Controllers\EventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [App\Http\Controllers\EventController::class, 'show'])->name('events.show');

// Profile routes
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', function () {
        return view('profile.edit');
    })->name('profile.edit');
    
    Route::put('/profile', function (\Illuminate\Http\Request $request) {
        // Update profile logic
        return back()->with('status', 'Profile updated!');
    })->name('profile.update');
    
    Route::post('/profile/avatar', function (\Illuminate\Http\Request $request) {
        // Update avatar logic
        return back()->with('status', 'Avatar updated!');
    })->name('profile.avatar.update');
});

// Authentication routes (if not already defined)
Route::post('/logout', function (\Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');
