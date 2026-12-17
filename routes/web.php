<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\GroupTourController;
use App\Http\Controllers\StorageController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\SiteUserController;
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\AttractionController;
use App\Http\Controllers\Admin\GroupPackageController;
use App\Http\Controllers\Admin\CurrencyExchangeRateController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UploadController;
use App\Http\Controllers\Admin\ItineraryController;
use App\Http\Controllers\Admin\GroupPackageItineraryController;
use App\Http\Controllers\Admin\WebsiteManagementController;
use App\Http\Controllers\Admin\PackageOfferController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\CalendarController;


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

// Storage Route - Serve images when symlink doesn't exist
// MUST be before other routes to catch /storage/* requests first
Route::get('/storage/{path}', [StorageController::class, 'image'])
    ->where('path', '.*')
    ->name('storage.image');



// Landing Page
Route::get('/', [\App\Http\Controllers\SiteController::class, 'index'])->name('landing');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
    // Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    // Route::post('/register', [AuthController::class, 'register']);
});

// Logout Route (accessible to authenticated users)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Public Package Routes
Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{slug}', [PackageController::class, 'show'])->name('packages.show');
Route::post('/packages/{slug}/calculate-price', [BookingController::class, 'calculatePricing'])->middleware('throttle:30,1')->name('packages.calculate-price');
Route::post('/packages/{slug}/get-quote', [BookingController::class, 'getQuote'])->middleware('throttle:30,1')->name('bookings.get-quote');

// Public Group Tour Routes
Route::get('/group-tours', [GroupTourController::class, 'index'])->name('group-tours.index');
Route::get('/group-tours/{slug}', [GroupTourController::class, 'show'])->name('group-tours.show');

// Public Quotation Route
Route::get('/quote/{slug}', [\App\Http\Controllers\QuotationController::class, 'show'])->name('quote.show');

// Booking routes (auth required)
Route::middleware('auth')->group(function () {
    Route::get('/book/package/{id}', [BookingController::class, 'showPackage'])->name('book.package.show');
    Route::post('/book/package', [BookingController::class, 'submitPackage'])->name('book.package.submit');
    Route::post('/book/check-coupon', [BookingController::class, 'checkCoupon'])->name('book.check-coupon');
});

// Admin CMS Routes (Protected)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::prefix('travel-desk')->name('travel-desk.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\TravelDeskController::class, 'index'])->name('index');
        Route::get('/data', [\App\Http\Controllers\Admin\TravelDeskController::class, 'show'])->name('data');
        Route::put('/data', [\App\Http\Controllers\Admin\TravelDeskController::class, 'update'])->name('update');
        Route::get('/fixed/{id}', [\App\Http\Controllers\Admin\TravelDeskController::class, 'fixed'])->whereNumber('id')->name('fixed');
    });

    // Refresh the session token before submitting long-running admin forms.
    Route::get('/session-token', function () {
        return response()->json(['token' => csrf_token()]);
    })->name('session-token');

    // Redirect /admin to dashboard
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Modules restricted to Super Admin
    Route::middleware('role:super_admin')->group(function () {
        // Countries Management
        Route::resource('countries', \App\Http\Controllers\Admin\CountryController::class);

        // Destinations Management
        Route::get('/destinations/countries', [DestinationController::class, 'getCountries'])->name('destinations.countries');
        Route::get('/destinations/locations', [DestinationController::class, 'getLocations'])->name('destinations.locations');
        Route::get('/destinations/cities', [DestinationController::class, 'getCities'])->name('destinations.cities');
        Route::resource('destinations', DestinationController::class);

        // Packages Management
        Route::resource('packages', AdminPackageController::class);
        Route::post('/packages/{id}/duplicate', [AdminPackageController::class, 'duplicate'])->name('packages.duplicate');
        Route::get('/packages/by-destination/{destinationId}', [AdminPackageController::class, 'getByPlace'])->name('packages.by-destination');

        // Services Management
        Route::resource('services', ServiceController::class);

        // Attractions Management
        Route::resource('attractions', AttractionController::class);

        // Group Packages Management
        Route::post('/group-packages/import-fixed-itinerary', [GroupPackageController::class, 'importFixedItinerary'])->name('group-packages.import-fixed-itinerary');
        Route::resource('group-packages', GroupPackageController::class);
        Route::get('/group-packages/by-destination/{destinationId}', [GroupPackageController::class, 'getByPlace'])->name('group-packages.by-destination');
        Route::post('/group-packages/{id}/duplicate', [GroupPackageController::class, 'duplicate'])->name('group-packages.duplicate');

        // Currency Exchange Rates Management
        Route::get('currency-converter', [CurrencyExchangeRateController::class, 'converter'])->name('currency-converter');
        Route::resource('currency-rates', CurrencyExchangeRateController::class);
        Route::post('currency-rates/bulk-update', [CurrencyExchangeRateController::class, 'bulkUpdate'])->name('currency-rates.bulk-update');

        // Users Management
        Route::resource('users', UserController::class);

        // Site Users (public users) Management
        Route::get('site-users', [SiteUserController::class, 'index'])->name('site-users.index');
        Route::post('site-users/{user}/ban', [SiteUserController::class, 'ban'])->name('site-users.ban');
        Route::delete('site-users/{user}', [SiteUserController::class, 'destroy'])->name('site-users.destroy');

        // Inventory Management
        Route::resource('hotels', \App\Http\Controllers\Admin\HotelController::class);
        Route::resource('activities', \App\Http\Controllers\Admin\ActivityController::class);
        Route::resource('transports', \App\Http\Controllers\Admin\TransportController::class);
        Route::resource('entry-tickets', \App\Http\Controllers\Admin\EntryTicketController::class);
        Route::resource('meals', \App\Http\Controllers\Admin\MealController::class);
        Route::resource('tourist-spots', \App\Http\Controllers\Admin\TouristSpotController::class);

        // Supplier Master
        Route::resource('suppliers', \App\Http\Controllers\Admin\SupplierController::class);

        // Coupon Management
        Route::resource('coupons', \App\Http\Controllers\Admin\CouponController::class);

        // Website Management
        Route::prefix('website')->name('website.')->group(function () {
            Route::get('/', [WebsiteManagementController::class, 'index'])->name('index');
            Route::post('/settings', [WebsiteManagementController::class, 'updateSettings'])->name('settings.update');
            Route::post('/banners', [WebsiteManagementController::class, 'storeBanner'])->name('banners.store');
            Route::post('/banners/{id}', [WebsiteManagementController::class, 'updateBanner'])->name('banners.update');
            Route::delete('/banners/{id}', [WebsiteManagementController::class, 'destroyBanner'])->name('banners.destroy');
        });

        // Run migrations (Utility to fix missing columns on production without relying on migrations table)
        Route::get('/run-migrations', function () {
            try {
                $output = [];
                // 1. Packages Table
                if (\Illuminate\Support\Facades\Schema::hasTable('packages')) {
                    \Illuminate\Support\Facades\Schema::table('packages', function (\Illuminate\Database\Schema\Blueprint $table) {
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('packages', 'highlights')) {
                            $table->json('highlights')->nullable()->after('short_description');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('packages', 'inclusions')) {
                            $table->json('inclusions')->nullable();
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('packages', 'exclusions')) {
                            $table->json('exclusions')->nullable();
                        }
                    });
                    $output[] = "Checked/Added columns to 'packages' table.";
                }

                // 2. Package Days Table
                if (\Illuminate\Support\Facades\Schema::hasTable('package_days')) {
                    \Illuminate\Support\Facades\Schema::table('package_days', function (\Illuminate\Database\Schema\Blueprint $table) {
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('package_days', 'highlights')) {
                            $table->json('highlights')->nullable()->after('description');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('package_days', 'inclusions')) {
                            $table->json('inclusions')->nullable()->after('highlights');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('package_days', 'exclusions')) {
                            $table->json('exclusions')->nullable()->after('inclusions');
                        }
                    });
                    $output[] = "Checked/Added columns to 'package_days' table.";
                }

                // 3. Unified Itineraries Tables
                if (\Illuminate\Support\Facades\Schema::hasTable('itineraries')) {
                    // Safe column addition using the new migration
                    require_once database_path('migrations/2026_10_10_000000_add_missing_columns_to_itineraries_table.php');
                    $migration1 = new \AddMissingColumnsToItinerariesTable();
                    $migration1->up();
                    $output[] = "Checked/Added missing columns to 'itineraries' table.";

                    // Run the data migration safely
                    require_once database_path('migrations/2026_09_22_100001_migrate_existing_itineraries_data.php');
                    $migration2 = new \MigrateExistingItinerariesData();
                    $migration2->up();
                    $output[] = "Migrated legacy itinerary data if necessary.";
                } else {
                    // If tables completely missing, run the original creation migration
                    require_once database_path('migrations/2026_09_22_100000_create_unified_itineraries_tables.php');
                    $migration1 = new \CreateUnifiedItinerariesTables();
                    $migration1->up();
                    $output[] = "Created Unified Itineraries Tables from scratch.";
                }
                
                // 3.5 Fix package_id issue on itineraries if it somehow exists
                if (\Illuminate\Support\Facades\Schema::hasTable('itineraries') && \Illuminate\Support\Facades\Schema::hasColumn('itineraries', 'package_id')) {
                    // Try to make it nullable using DB statement directly (faster and safer than Doctrine)
                    \Illuminate\Support\Facades\DB::statement('ALTER TABLE itineraries MODIFY package_id BIGINT UNSIGNED NULL');
                    $output[] = "Made 'package_id' nullable on 'itineraries' table.";
                }
                    
                if (\Illuminate\Support\Facades\Schema::hasTable('itinerary_days')) {
                    \Illuminate\Support\Facades\Schema::table('itinerary_days', function (\Illuminate\Database\Schema\Blueprint $table) {
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('itinerary_days', 'highlights')) {
                            $table->json('highlights')->nullable()->after('description');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('itinerary_days', 'inclusions')) {
                            $table->json('inclusions')->nullable()->after('highlights');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('itinerary_days', 'exclusions')) {
                            $table->json('exclusions')->nullable()->after('inclusions');
                        }
                    });
                }
                $output[] = "Checked/Added highlights columns to 'itinerary_days' tables.";

                // 4. Fixed Itineraries Table & Columns
                if (\Illuminate\Support\Facades\Schema::hasTable('fixed_itineraries')) {
                    \Illuminate\Support\Facades\Schema::table('fixed_itineraries', function (\Illuminate\Database\Schema\Blueprint $table) {
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('fixed_itineraries', 'destination_id')) {
                            $table->foreignId('destination_id')->nullable()->after('supplier_id');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('fixed_itineraries', 'supplier_ids')) {
                            $table->json('supplier_ids')->nullable()->after('supplier_id');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('fixed_itineraries', 'duration_days')) {
                            $table->integer('duration_days')->default(1)->after('title');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('fixed_itineraries', 'duration_nights')) {
                            $table->integer('duration_nights')->default(0)->after('duration_days');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('fixed_itineraries', 'short_description')) {
                            $table->text('short_description')->nullable()->after('duration_nights');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('fixed_itineraries', 'highlights')) {
                            $table->json('highlights')->nullable()->after('itinerary_description');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('fixed_itineraries', 'inclusions')) {
                            $table->json('inclusions')->nullable()->after('highlights');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('fixed_itineraries', 'exclusions')) {
                            $table->json('exclusions')->nullable()->after('inclusions');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('fixed_itineraries', 'terms_conditions')) {
                            $table->text('terms_conditions')->nullable()->after('exclusions');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('fixed_itineraries', 'days')) {
                            $table->json('days')->nullable()->after('terms_conditions');
                        }
                        if (!\Illuminate\Support\Facades\Schema::hasColumn('fixed_itineraries', 'image')) {
                            $table->string('image')->nullable()->after('currency');
                        }
                    });
                    $output[] = "Checked/Added missing columns to 'fixed_itineraries' table.";
                }

                // 4.1 Repair missing supplier_ids columns across all tables
                if (file_exists(database_path('migrations/2026_10_14_000000_repair_missing_supplier_ids_columns.php'))) {
                    require_once database_path('migrations/2026_10_14_000000_repair_missing_supplier_ids_columns.php');
                    $repairMig = new \RepairMissingSupplierIdsColumns();
                    $repairMig->up();
                    $output[] = "Repaired supplier_ids columns on fixed_itineraries, itineraries, and itinerary_b2b_details.";
                }

                // 4.2 Group Departures Tables
                if (file_exists(database_path('migrations/2026_10_14_010000_create_group_departures_tables.php'))) {
                    require_once database_path('migrations/2026_10_14_010000_create_group_departures_tables.php');
                    $grpDepMig = new \CreateGroupDeparturesTables();
                    $grpDepMig->up();
                    $output[] = "Checked/Created group_departures and group_departure_customers tables.";
                }

                // 5. Leads Table
                if (!\Illuminate\Support\Facades\Schema::hasTable('leads')) {
                    \Illuminate\Support\Facades\Schema::create('leads', function (\Illuminate\Database\Schema\Blueprint $table) {
                        $table->id();
                        $table->string('name')->nullable();
                        $table->string('email')->nullable();
                        $table->string('phone')->nullable();
                        $table->string('source')->default('Meta Ads');
                        $table->string('campaign_name')->nullable();
                        $table->string('form_id')->nullable();
                        $table->string('leadgen_id')->nullable()->unique();
                        $table->string('status')->default('New');
                        $table->text('notes')->nullable();
                        $table->json('raw_data')->nullable();
                        $table->timestamps();
                    });
                    $output[] = "Created 'leads' table.";
                }

                // Try running artisan migrate --force safely
                try {
                    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
                    $output[] = "Ran artisan migrate --force.";
                } catch (\Throwable $migEx) {
                    $output[] = "Artisan migrate notice: " . $migEx->getMessage();
                }

                // Clear schema cache just in case
                \Illuminate\Support\Facades\Artisan::call('cache:clear');

                return response()->json([
                    'success' => true,
                    'message' => 'Database tables updated successfully!',
                    'output' => implode('<br>', $output)
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update tables.',
                    'error' => $e->getMessage()
                ], 500);
            }
        })->name('run-migrations');

        // Package Offers Management
        Route::resource('package-offers', PackageOfferController::class);

        // Bookings Deletion (Super Admin Only)
        Route::delete('bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');
        Route::post('bookings/{id}/restore', [AdminBookingController::class, 'restore'])->name('bookings.restore');
        Route::delete('bookings/{id}/force-delete', [AdminBookingController::class, 'forceDelete'])->name('bookings.forceDelete');
    });

    // Global Search
    Route::get('search', [SearchController::class, 'index'])->name('search');

    // In-app PWA notifications
    Route::get('notifications/unread', [\App\Http\Controllers\Admin\NotificationController::class, 'unread'])->name('notifications.unread');
    Route::post('notifications/push-subscriptions', [\App\Http\Controllers\Admin\PushSubscriptionController::class, 'store'])->name('notifications.push-subscriptions.store');
    Route::delete('notifications/push-subscriptions', [\App\Http\Controllers\Admin\PushSubscriptionController::class, 'destroy'])->name('notifications.push-subscriptions.destroy');
    Route::post('notifications/{notification}/read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('notifications/read-all', [\App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Super Admin can broadcast a custom message to the internal staff app.
    Route::middleware('role:super_admin')->group(function () {
        Route::resource('notification-campaigns', \App\Http\Controllers\Admin\NotificationCampaignController::class)
            ->only(['index', 'create', 'store', 'show']);
    });

    // Calendar
    Route::get('calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('calendar/events', [CalendarController::class, 'events'])->name('calendar.events');

    // Bookings Management
    Route::get('bookings/create', [AdminBookingController::class, 'create'])->name('bookings.create');
    Route::post('bookings', [AdminBookingController::class, 'store'])->name('bookings.store');
    Route::get('bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show')->withTrashed();
    Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::post('bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.updateStatus')->withTrashed();

    Route::get('b2b-itineraries/{id}/whatsapp', [\App\Http\Controllers\Admin\B2BItineraryController::class, 'whatsapp'])->name('b2b-itineraries.whatsapp');

    // Agencies Management
    Route::resource('agencies', \App\Http\Controllers\Admin\AgencyController::class);

    // B2B Itineraries (Admin creates for Agency)
    Route::get('b2b-itineraries-kanban', [\App\Http\Controllers\Admin\B2BItineraryController::class, 'kanban'])->name('b2b-itineraries.kanban');
    Route::patch('b2b-itineraries/{id}/status', [\App\Http\Controllers\Admin\B2BItineraryController::class, 'updateStatus'])->name('b2b-itineraries.updateStatus');
    Route::resource('b2b-itineraries', \App\Http\Controllers\Admin\B2BItineraryController::class);
    Route::get('b2b-itineraries/{id}/pdf', [\App\Http\Controllers\Admin\B2BItineraryController::class, 'pdf'])->name('b2b-itineraries.pdf');

    // B2C Itineraries (Direct/Walk-in Customers)
    Route::resource('b2c-itineraries', \App\Http\Controllers\Admin\B2CItineraryController::class);
    Route::get('b2c-itineraries/{id}/pdf', [\App\Http\Controllers\Admin\B2CItineraryController::class, 'pdf'])->name('b2c-itineraries.pdf');
    Route::get('b2c-itineraries/{id}/whatsapp', [\App\Http\Controllers\Admin\B2CItineraryController::class, 'whatsapp'])->name('b2c-itineraries.whatsapp');
    Route::get('b2c-itineraries-kanban', [\App\Http\Controllers\Admin\B2CItineraryController::class, 'kanban'])->name('b2c-itineraries.kanban');
    Route::patch('b2c-itineraries/{id}/status', [\App\Http\Controllers\Admin\B2CItineraryController::class, 'updateStatus'])->name('b2c-itineraries.updateStatus');

    // Sales follow-up work queue for active direct leads.
    Route::get('follow-ups', [\App\Http\Controllers\Admin\FollowupController::class, 'index'])->name('follow-ups.index');
    Route::post('follow-ups/{id}/complete', [\App\Http\Controllers\Admin\FollowupController::class, 'complete'])->name('follow-ups.complete');
    Route::post('follow-ups/{id}/snooze', [\App\Http\Controllers\Admin\FollowupController::class, 'snooze'])->name('follow-ups.snooze');
    Route::post('follow-ups/{id}/close', [\App\Http\Controllers\Admin\FollowupController::class, 'close'])->name('follow-ups.close');

    // Group Itineraries (Dynamic Group Packages)
    Route::resource('group-itineraries', \App\Http\Controllers\Admin\GroupItineraryController::class);
    Route::get('group-itineraries/{id}/pdf', [\App\Http\Controllers\Admin\GroupItineraryController::class, 'pdf'])->name('group-itineraries.pdf');
    Route::get('group-itineraries/{id}/whatsapp', [\App\Http\Controllers\Admin\GroupItineraryController::class, 'whatsapp'])->name('group-itineraries.whatsapp');

    // Fixed Itineraries (Multi-country, fixed-price, single-vendor)
    Route::get('fixed-itineraries/{id}/pdf', [\App\Http\Controllers\Admin\FixedItineraryController::class, 'pdf'])->name('fixed-itineraries.pdf');
    Route::get('fixed-itineraries/{id}/whatsapp', [\App\Http\Controllers\Admin\FixedItineraryController::class, 'whatsapp'])->name('fixed-itineraries.whatsapp');
    Route::post('fixed-itineraries/{id}/duplicate', [\App\Http\Controllers\Admin\FixedItineraryController::class, 'duplicate'])->name('fixed-itineraries.duplicate');
    Route::resource('fixed-itineraries', \App\Http\Controllers\Admin\FixedItineraryController::class);

    // Manual WhatsApp Marketing Campaigns
    Route::patch('marketing-campaigns/{marketingCampaign}/recipients/{recipient}', [\App\Http\Controllers\Admin\MarketingCampaignController::class, 'updateRecipient'])->name('marketing-campaigns.recipients.update');
    Route::resource('marketing-campaigns', \App\Http\Controllers\Admin\MarketingCampaignController::class)->only(['index', 'create', 'store', 'show']);

    // Group Departures (announced dates, rates, capacity and customer roster)
    Route::post('group-departures/{groupDeparture}/customers', [\App\Http\Controllers\Admin\GroupDepartureController::class, 'addCustomer'])->name('group-departures.customers.store');
    Route::patch('group-departures/{groupDeparture}/customers/{customer}', [\App\Http\Controllers\Admin\GroupDepartureController::class, 'updateCustomer'])->name('group-departures.customers.update');
    Route::delete('group-departures/{groupDeparture}/customers/{customer}', [\App\Http\Controllers\Admin\GroupDepartureController::class, 'destroyCustomer'])->name('group-departures.customers.destroy');
    Route::get('group-departures/{groupDeparture}/itinerary', [\App\Http\Controllers\Admin\GroupDepartureController::class, 'downloadItinerary'])->name('group-departures.itinerary');
    Route::get('group-departures/{groupDeparture}/whatsapp', [\App\Http\Controllers\Admin\GroupDepartureController::class, 'whatsapp'])->name('group-departures.whatsapp');
    Route::resource('group-departures', \App\Http\Controllers\Admin\GroupDepartureController::class);

    // Shared Itinerary Architecture Routes (B2C & B2B)
    Route::prefix('itineraries')->name('itineraries.')->group(function () {
        Route::get('b2c/{b2c}/pdf', [\App\Http\Controllers\Admin\Itinerary\B2CItineraryController::class, 'generatePdf'])->name('b2c.pdf');
        Route::get('b2c/{b2c}/whatsapp', [\App\Http\Controllers\Admin\Itinerary\B2CItineraryController::class, 'shareWhatsapp'])->name('b2c.whatsapp');
        Route::post('b2c/import', [\App\Http\Controllers\Admin\Itinerary\B2CItineraryController::class, 'import'])->name('b2c.import');
        Route::resource('b2c', \App\Http\Controllers\Admin\Itinerary\B2CItineraryController::class);
        Route::resource('b2b', \App\Http\Controllers\Admin\Itinerary\B2BItineraryController::class);

        // Standard Packages Itinerary Legacy Routes
        Route::get('/', [ItineraryController::class, 'index'])->name('index');
        Route::get('/{id}/edit', [ItineraryController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ItineraryController::class, 'update'])->name('update');
        Route::post('/{id}/generate', [ItineraryController::class, 'generate'])->name('generate');
        Route::delete('/{id}', [ItineraryController::class, 'destroy'])->name('destroy');
        Route::get('/{id}/preview', [ItineraryController::class, 'preview'])->name('preview');
        Route::get('/{id}/pdf', [ItineraryController::class, 'exportPdf'])->name('pdf');
        Route::post('/{id}/add-day', [ItineraryController::class, 'addDay'])->name('add-day');
        Route::delete('/{id}/day/{dayIndex}', [ItineraryController::class, 'removeDay'])->name('remove-day');
    });

    // Group Package Itineraries Management (Templates)
    Route::prefix('group-package-itineraries')->name('group-package-itineraries.')->group(function () {
        Route::get('/', [GroupPackageItineraryController::class, 'index'])->name('index');
        Route::get('/{id}/edit', [GroupPackageItineraryController::class, 'edit'])->name('edit');
        Route::put('/{id}', [GroupPackageItineraryController::class, 'update'])->name('update');
        Route::post('/{id}/generate', [GroupPackageItineraryController::class, 'generate'])->name('generate');
        Route::delete('/{id}', [GroupPackageItineraryController::class, 'destroy'])->name('destroy');
        Route::get('/{id}/preview', [GroupPackageItineraryController::class, 'preview'])->name('preview');
        Route::get('/{id}/pdf', [GroupPackageItineraryController::class, 'exportPdf'])->name('pdf');
        Route::post('/{id}/add-day', [GroupPackageItineraryController::class, 'addDay'])->name('add-day');
        Route::delete('/{id}/day/{dayIndex}', [GroupPackageItineraryController::class, 'removeDay'])->name('remove-day');
    });

    // Expenses Management
    Route::get('expenses', [\App\Http\Controllers\Admin\ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('expenses', [\App\Http\Controllers\Admin\ExpenseController::class, 'store'])->name('expenses.store');
    Route::delete('expenses/{id}', [\App\Http\Controllers\Admin\ExpenseController::class, 'destroy'])->name('expenses.destroy');

    // Vendor Sharing
    Route::get('expenses/{id}/whatsapp-vendor', [\App\Http\Controllers\Admin\VendorShareController::class, 'whatsapp'])->name('expenses.whatsapp-vendor');
    Route::get('expenses/{id}/pdf-vendor', [\App\Http\Controllers\Admin\VendorShareController::class, 'pdf'])->name('expenses.pdf-vendor');

    // Upload
    Route::post('/upload/image', [UploadController::class, 'uploadImage'])->name('upload.image');
    Route::post('/upload/images', [UploadController::class, 'uploadMultipleImages'])->name('upload.images');

    // Reviews Management
    Route::post('reviews/bulk-action', [ReviewController::class, 'bulkAction'])->name('reviews.bulk-action');
    Route::post('reviews/{id}/toggle-featured', [ReviewController::class, 'toggleFeatured'])->name('reviews.toggle-featured');
    Route::post('reviews/{id}/status', [ReviewController::class, 'updateStatus'])->name('reviews.updateStatus');
    Route::resource('reviews', ReviewController::class);
});

// PWA asset routes to handle root-level requests in subdirectory environments
Route::get('/manifest.json', function () {
    return response()->file(public_path('manifest.json'), [
        'Content-Type' => 'application/json'
    ]);
});

Route::get('/service-worker.js', function () {
    return response()->file(public_path('service-worker.js'), [
        'Content-Type' => 'application/javascript'
    ]);
});

Route::get('/offline.html', function () {
    return response()->file(public_path('offline.html'));
});
