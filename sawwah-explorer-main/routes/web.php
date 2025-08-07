<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RequestAdminController;
use App\Http\Controllers\Admin\SuggestionAdminController;
use App\Http\Controllers\Admin\TripAdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SuggestionController;
use App\Http\Controllers\TouristAreaController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\TripRequestController;
use App\Http\Controllers\User\MyRequestController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

// Route::get('/', function () {
//     return view('welcome');
// });

use App\Models\Trip;
use Illuminate\Http\Request;

Route::get('/api/trips-by-destination', function (Request $request) {
    $destinationId = $request->query('destination_id');
    $trips = Trip::where('destination_id', $destinationId)->get();

    return response()->json($trips);
});

Route::group(
    ['prefix' => LaravelLocalization::setLocale(), 'middleware' => ['localeSessionRedirect', 'localizationRedirect']],

    function () {

        // هذا السطر هو الحل الرئيسي:
        \Livewire\Livewire::setUpdateRoute(
            fn($handle) =>
            Route::post('/livewire/update', $handle)
                ->name('livewire.update')
        );


        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/trip/{id}', [TripController::class, 'show']);
        // باقي الروابط...
    
        Route::get('/tourist-areas', \App\Livewire\Pages\TouristAreas::class)->name('tourist-areas');


        // Public
        Route::get('/', [HomeController::class, 'index']);
        Route::get('/trip/{id}', [TripController::class, 'show']);


        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews');



        Route::get('/contact', function () {
            return view('pages.contact');
        })->name('contact');



        Route::get('/dashboard', function () {
            return view('dashboard');
        })->middleware(['auth', 'verified'])->name('dashboard');

        Route::middleware('auth')->group(function () {
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        });

        require __DIR__ . '/auth.php';

        // Route::get('/tourist-areas', [TouristAreaController::class, 'index'])->name('tourist-areas');
    

        // Protected routes for authenticated users
        Route::middleware(['auth'])->group(function () {
            // Route::get('/request-trip/{trip_id?}', [TripRequestController::class, 'create']);
            // Route::post('/request-trip', [TripRequestController::class, 'store']);
            // Route::get('/suggestions', [SuggestionController::class, 'create']);
            // Route::post('/suggestions', [SuggestionController::class, 'store']);
        });

        Route::middleware('auth')->group(function () {
            Route::get('/request-trip/{trip_id}', [TripRequestController::class, 'create'])->name('request-trip.create');
            Route::post('/request-trip', [TripRequestController::class, 'store'])->name('request-trip.store');
        });

        Route::middleware('auth')->group(function () {
            Route::get('/suggestions', [SuggestionController::class, 'create'])->name('suggestions.create');
            Route::post('/suggestions', [SuggestionController::class, 'store'])->name('suggestions.store');
        });

        Route::get('/trip/{id}', [TripController::class, 'show'])->name('trip.show');

        Route::get('/my-requests', [MyRequestController::class, 'index'])->name('my-requests');

        // Admin panel (auth + custom is_admin)
        Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
            Route::resource('/trips', TripAdminController::class);
            Route::get('/trips/{trip}/view', [TripAdminController::class, 'show'])->name('trips.view');
            Route::resource('/requests', RequestAdminController::class);
            // Route::resource('/suggestions', SuggestionAdminController::class);
            Route::resource('/suggestions', SuggestionAdminController::class)->only(['index', 'show', 'destroy']);
        });


    }
);
