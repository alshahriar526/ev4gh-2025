<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GBMemberController;
use App\Http\Controllers\NewsEventController;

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

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/', function () {
//     return view('front.page.index');
// });

 Route::get('/', [NewsEventController::class, 'frontIndex'])->name('index');



Route::get('/about', function () {
    return view('front.page.about');
})->name("about");


Route::get('/testimonial', function () {
    return view('front.page.testimonial');
})->name("testimonial");


Route::get('/newsletter', function () {
    return view('front.page.newsletter');
})->name("newsletter");

// Our funders and partners

Route::get('/our-funders-and-partners', function () {
    return view('front.page.our-funders-and-partners');
})->name("our-funders-and-partners");


Route::get('/our-donors-2026', function () {
    return view('front.page.our-donors-2026');
})->name("our-donors-2026");


Route::get('/call-for-applications-2026', function () {
    return view('front.page.call-for-applications-2026');
})->name("call-for-applications-2026");





Route::prefix('gb-members')->group(function () {
    Route::get('/', [GBMemberController::class, 'index'])->name('gb_members.index');
    // Route::get('/create', [GBMemberController::class, 'create'])->name('gb_members.create');
    // Route::post('/import', [GBMemberController::class, 'importCsv'])->name('gb_members.import');
    // Route::get('/{id}', [GBMemberController::class, 'show'])->name('gb_members.show');
    // Route::delete('/{id}', [GBMemberController::class, 'destroy'])->name('gb_members.destroy');
});

// Admin
Route::resource('news-events', NewsEventController::class);



// Past Venture

Route::get('/past-venture/2024', function () {
    return view('front.page.past-venture.past-venture-2024');
})->name("past-venture.2024");

Route::get('/past-venture/2026', function () {
    return view('front.page.past-venture.past-venture-2026');
})->name("past-venture.2026");



Route::get('/past-venture/2022', function () {
    return view('front.page.past-venture.past-venture-2022');
})->name("past-venture.2022");

Route::get('/past-venture/2018', function () {
    return view('front.page.past-venture.past-venture-2018');
})->name("past-venture.2018");

Route::get('/past-venture/2016', function () {
    return view('front.page.past-venture.past-venture-2016');
})->name("past-venture.2016");

Route::get('/past-venture/2014', function () {
    return view('front.page.past-venture.past-venture-2014');
})->name("past-venture.2014");

Route::get('/past-venture/2013', function () {
    return view('front.page.past-venture.past-venture-2013');
})->name("past-venture.2013");

Route::get('/past-venture/2012', function () {
    return view('front.page.past-venture.past-venture-2012');
})->name("past-venture.2012");

Route::get('/past-venture/2010', function () {
    return view('front.page.past-venture.past-venture-2010');
})->name("past-venture.2010");



use App\Http\Controllers\NewsletterController;

Route::post('/subscribe-newsletter', [NewsletterController::class, 'store'])->name('newsletter.subscribe');


// New Year photo card (made on the home page; saved only when the visitor agrees)
use App\Http\Controllers\NewYearCardController;

Route::post('/new-year-card', [NewYearCardController::class, 'store'])
    ->middleware('throttle:20,1')->name('new-year-card.store');
Route::post('/new-year-card/{card}/track', [NewYearCardController::class, 'track'])
    ->middleware('throttle:60,1')->name('new-year-card.track');
Route::get('/new-year-card/{card}', [NewYearCardController::class, 'show'])->name('new-year-card.show');

// Admin: list, hide and delete cards (password from NYCARD_ADMIN_USER / NYCARD_ADMIN_PASSWORD in .env)
// Route::prefix('admin/new-year-cards')->middleware('nycard.admin')->name('admin.new-year-cards.')->group(function () {
Route::prefix('admin/new-year-cards')->name('admin.new-year-cards.')->group(function () {
    Route::get('/', [NewYearCardController::class, 'adminIndex'])->name('index');
    Route::patch('/{card}/toggle', [NewYearCardController::class, 'toggle'])->name('toggle');
    Route::delete('/{card}', [NewYearCardController::class, 'destroy'])->name('destroy');
});

