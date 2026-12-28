<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ValuationMapController;
use App\Http\Controllers\ValuationAdminController;


/*
|---------------------------------------------------------------------------|
| Main Routes                                                               |
|---------------------------------------------------------------------------|
*/
Route::post('/switch-language', function (Illuminate\Http\Request $request) {
    $input = $request->validate(['locale' => ['required', 'string', Illuminate\Validation\Rule::in(['en', 'km'])]]);
    $request->session()->put('locale', $input['locale']);
    return redirect()->back();
})->name('switch.language');
Route::get('/', [HomeController::class,'index'] )->name('main.home');
Route::get('/land-price-map', [ValuationMapController::class, 'index'])->name('main.valuation-map');
Route::get('/land-price-map/data', [ValuationMapController::class, 'data'])->name('main.valuation-map.data');
Route::get('/land-price-map/parcels', [ValuationMapController::class, 'parcels'])->name('main.valuation-map.parcels');
Route::get('/land-price-map/rentals', [ValuationMapController::class, 'rentals'])->name('main.valuation-map.rentals');
Route::get('/land-price-map/rentals/search', [ValuationMapController::class, 'searchRentals'])->name('main.valuation-map.rentals.search');
Route::get('/rental-location/area', [\App\Http\Controllers\RentalLocationController::class, 'area'])->name('main.rental-location.area');
Route::get('/test', [HomeController::class,'test'] )->name('main.test');
Route::get('/cron', [HomeController::class,'cronJobSubscription'] )->name('main.cron');
Route::get('/user-stats', [HomeController::class,'userStats'] )->name('main.user-stats');
Route::get('/revenue-chart', [HomeController::class,'revenueChart'] )->name('main.revenue-chart')->middleware(['admin', 'admin.permission:Manage Subscriptions']);
Route::get('/about', [HomeController::class,'about'] )->name('main.about');
// Route::get('/google-redirect', function () {
//     return abort(404);
// })->name('google.redirect');
// Route::get('/auth/google/callback', [AuthController::class, 'googleCallback'])->name('google.callback');
Route::get('/auth/{provider}', [AuthController::class, 'redirectToProvider'])->name('social.redirect');
Route::get('/auth/{provider}/callback', [AuthController::class, 'handleProviderCallback'])->name('social.callback');

Route::get('/contact', [HomeController::class,'contact'] )->name('main.contact');
Route::post('/contact-submit', [HomeController::class,'submitContact'] )->name('main.submit-contact');
Route::get('/terms', [HomeController::class,'terms'] )->name('main.terms');
Route::get('/privacy-policy', [HomeController::class,'privacyPolicy'] )->name('main.privacy-policy');
Route::get('/properties', [HomeController::class,'properties'] )->name('main.properties');
Route::get('/search-properties', [HomeController::class,'searchQuery'] )->name('main.search-query');
Route::post('/properties', [HomeController::class,'searchProperties'] )->name('main.search-properties');


Route::get('/rentals', [HomeController::class,'Rentals'] )->name('main.rentals');
Route::get('/search-rentals', [HomeController::class,'searchRentalsQuery'] )->name('main.search-rental');
Route::post('/rentals', [HomeController::class,'searchRentals'] )->name('main.search-rentals');

Route::get('/visit-property/{property:slug}', [HomeController::class, 'visitProperty'])->name('main.visit-property');
Route::post('/visit-property', [HomeController::class, 'makeAppointment'])->name('main.make-appointment');
Route::get('/property/{property:slug}', [HomeController::class, 'ViewProperty'])->name('main.view-property');
Route::get('/rental/{rental:slug}', [HomeController::class, 'ViewRental'])->name('main.view-rental');
Route::get('/switch-view/{view?}/{map?}', [HomeController::class, 'switchView'])->name('main.switch-view');

Route::get('/pages/{slug}', [HomeController::class, 'staticPageRedirect'])->name('main.view-page');


Route::get('/get-districts/{code}', [HomeController::class, 'getDistricts'])->name('getDistricts');
Route::get('/get-communes/{code}', [HomeController::class, 'getCommunes'])->name('getCommunes');
Route::get('/get-villages/{code}', [HomeController::class, 'getVillages'])->name('getVillages');
Route::get('/get-average-price', [HomeController::class, 'getAveragePrice']);




/*
|---------------------------------------------------------------------------|
| User Routes                                                               |
|---------------------------------------------------------------------------|
*/
Route::group(['prefix' => 'user' ,'middleware' => ['auth', 'user']], function () {
    Route::get('/valuations', [\App\Http\Controllers\UserValuationController::class, 'index'])->name('user.valuations.index');
    Route::get('/valuations/create', [\App\Http\Controllers\UserValuationController::class, 'create'])->name('user.valuations.create');
    Route::post('/valuations', [\App\Http\Controllers\UserValuationController::class, 'store'])->name('user.valuations.store');
    Route::get('/valuations/{id}/edit', [\App\Http\Controllers\UserValuationController::class, 'edit'])->whereNumber('id')->name('user.valuations.edit');
    Route::put('/valuations/{id}', [\App\Http\Controllers\UserValuationController::class, 'update'])->whereNumber('id')->name('user.valuations.update');
    Route::get('/dashboard',[UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/wishlist', [\App\Http\Controllers\WishlistController::class, 'index'])->name('user.wishlist');
    Route::post('/wishlist/{propertyId}/{type}', [\App\Http\Controllers\WishlistController::class, 'store'])->whereNumber('propertyId')->whereIn('type', ['property', 'rental'])->name('user.wishlist.store');
    Route::delete('/wishlist/{id}', [\App\Http\Controllers\WishlistController::class, 'destroy'])->whereNumber('id')->name('user.wishlist.destroy');


    Route::get('/membership',[UserController::class, 'membership'])->name('user.membership');
    Route::get('/my-subscriptions',[UserController::class, 'mySubscriptions'])->name('user.my-subscriptions');
    Route::get('/notifications/{id}', [UserController::class, 'viewNotifications'])
     ->name('user.notification');


    Route::get('/manage-rentals',[UserController::class, 'manageRentals'])->name('user.manage-rentals');
    Route::get('/edit-rental/{property:slug}',[UserController::class, 'editRental'])->name('user.edit-rental');
    Route::post('/update-rental',[UserController::class, 'updateRental'])->name('user.update-rental');
    Route::get('/delete-rental/{id}',[UserController::class, 'deleteRental'])->name('user.delete-rental');
    Route::get('/post-rental', [UserController::class,'postRental'] )->name('user.post-rental');
    Route::get('/post-new-rental/{type}', [UserController::class,'postNewRental'] )->name('user.post-new-rental');
    Route::post('/post-rental', [UserController::class,'submitRental'] )->name('user.submit-rental');
    route::post('delete-file',[UserController::class,'deleteFile'])->name('user.deleteFile');

    Route::get('/manage-other-rentals',[UserController::class, 'manageOtherRentals'])->name('user.manage-other-rentals');
    Route::get('/edit-other-rental/{rental:slug}',[UserController::class, 'editOtherRental'])->name('user.edit-other-rental');
    Route::post('/update-other-rental',[UserController::class, 'updateOtherRental'])->name('user.update-other-rental');
    Route::get('/delete-other-rental/{id}',[UserController::class, 'deleteOtherRental'])->name('user.delete-other-rental');
    Route::get('/post-other-rental', [UserController::class,'postOtherRental'] )->name('user.post-other-rental');
    Route::get('/post-new-other-rental/{type}', [UserController::class,'postNewOtherRental'] )->name('user.post-new-other-rental');
    Route::post('/post-other-rental', [UserController::class,'submitOtherRental'] )->name('user.submit-other-rental');
    route::post('delete-rental-file',[UserController::class,'deleteRentalFile'])->name('user.deleteRentalFile');

    Route::post('/submit-review',[UserController::class, 'addReview'])->name('user.submit-review');

    Route::get('/view-appointments',[UserController::class, 'viewAppointments'])->name('user.view-appointments');



    Route::get('/edit-profile',[UserController::class, 'editProfile'])->name('user.edit-profile');
    Route::post('/update-profile',[UserController::class, 'updateProfile'])->name('user.update-profile');
    Route::get('/delete-profile-pic',[UserController::class, 'deleteProfilePicture'])->name('user.delete-profile-pic');

    Route::get('/subscribe-plan/{plan}/{period}/{type}',[UserController::class, 'subscribePlan'])->name('user.subscribe-plan');
    Route::get('success',[UserController::class, 'success'])->name('user.success');
    Route::get('failed',[UserController::class, 'failed'])->name('user.failed');


    Route::get('/share-on-telegram/{propertyId}/{type?}/', [UserController::class, 'sendToTelegram'])->name('user.share-on-telegram');
    Route::get('/share-on-facebook/{propertyId}/{type?}/',  [UserController::class, 'shareOnFacebook'])->name('user.share-on-facebook');

    Route::get('/logout', [UserController::class,'logout'] )->name('user.logout');
});

/*
|---------------------------------------------------------------------------|
| Admin Routes                                                              |
|---------------------------------------------------------------------------|
*/
Route::group(['prefix' => 'admin' ,'middleware' => ['admin']], function () {
    Route::get('/geo-locations', [\App\Http\Controllers\GeoLocationController::class, 'index'])->name('admin.geo-locations');
    Route::get('/notifications/{id}', [AdminController::class, 'viewNotifications'])
     ->name('admin.notification');

    Route::get('/dashboard',[AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/edit-profile',[AdminController::class, 'editProfile'])->name('admin.edit-profile');
    Route::post('/update-profile',[AdminController::class, 'updateProfile'])->name('admin.update-profile');
    Route::get('/delete-profile-pic',[AdminController::class, 'deleteProfilePicture'])->name('admin.delete-profile-pic');

    foreach (['valuations' => 'records', 'valuation-boundaries' => 'boundaries'] as $prefix => $kind) {
        Route::middleware('admin.permission:'.($kind === 'records' ? 'Manage Valuations' : 'Manage Valuation Boundaries'))->group(function () use ($prefix, $kind) {
            $base = '/valuations/'.$kind;
            foreach ([
                ['get', $base, 'index', 'index'],
                ['get', $base.'/create', 'create', 'create'],
                ['post', $base, 'store', 'store'],
                ['get', $base.'/{id}', 'show', 'show'],
                ['get', $base.'/{id}/edit', 'edit', 'edit'],
                ['put', $base.'/{id}', 'update', 'update'],
            ] as [$verb, $uri, $method, $name]) {
                Route::$verb($uri, [ValuationAdminController::class, $method])->whereNumber('id')
                    ->defaults('kind', $kind)->name('admin.'.$prefix.'.'.$name);
            }
            foreach (['submit' => 'post', 'archive' => 'delete', 'restore' => 'post'] as $action => $verb) {
                Route::$verb($base.'/{id}/'.$action, [ValuationAdminController::class, 'action'])->whereNumber('id')
                    ->defaults('kind', $kind)->defaults('operation', $action)->name('admin.'.$prefix.'.'.$action);
            }
        });
    }
    Route::middleware('admin.permission:Manage Valuation Imports')->group(function () {
        Route::get('/valuation-imports', [ValuationAdminController::class, 'imports'])->name('admin.valuation-imports.index');
        Route::get('/valuation-imports/create', [ValuationAdminController::class, 'createImport'])->name('admin.valuation-imports.create');
        Route::get('/valuation-imports/template', [ValuationAdminController::class, 'template'])->name('admin.valuation-imports.template');
        Route::post('/valuation-imports', [ValuationAdminController::class, 'stageImport'])->name('admin.valuation-imports.stage');
        Route::get('/valuation-imports/{id}', [ValuationAdminController::class, 'showImport'])->whereNumber('id')->name('admin.valuation-imports.show');
        Route::post('/valuation-imports/{id}/commit', [ValuationAdminController::class, 'commitImport'])->whereNumber('id')->name('admin.valuation-imports.commit');
        Route::post('/valuation-imports/{id}/submit', [ValuationAdminController::class, 'batch'])->whereNumber('id')
            ->defaults('operation', 'submit')->name('admin.valuation-imports.submit');
    });
    foreach (['review' => 'Manage Valuation Reviews', 'publication' => 'Publish Valuations'] as $queue => $permission) {
        Route::middleware('admin.permission:'.$permission)->group(function () use ($queue) {
            Route::get('/valuation-'.$queue, [ValuationAdminController::class, 'queue'])->defaults('queue', $queue)->name('admin.valuation-'.$queue.'.index');
            Route::post('/valuation-'.$queue.'/batches/{id}', [ValuationAdminController::class, 'batch'])->whereNumber('id')
                ->defaults('operation', $queue === 'review' ? 'review' : 'publish')->name('admin.valuation-'.$queue.'.batch');
            foreach ($queue === 'review' ? ['review', 'reject'] : ['publish', 'unpublish'] as $action) {
                Route::post('/valuation-'.$queue.'/{id}/{kind}/'.$action, [ValuationAdminController::class, 'action'])
                    ->whereIn('kind', ['records', 'boundaries'])->whereNumber('id')->defaults('operation', $action)
                    ->name('admin.valuation-'.$queue.'.'.$action);
            }
        });
    }

    Route::middleware(['admin.permission:Manage Users'])->group(function () {
        Route::get('/manage-users',[AdminController::class, 'manageUsers'])->name('admin.manage-users');
        Route::get('/ban-user/{id}',[AdminController::class, 'banUser'])->name('admin.ban-user');
        Route::get('/unban-user/{id}',[AdminController::class, 'unbanUser'])->name('admin.unban-user');
        Route::post('/change-user-password',[AdminController::class, 'changeUserPassword'])->name('admin.change-user-password');
    });

    Route::middleware(['admin.permission:Manage Admins'])->group(function () {
        Route::get('/manage-admins',[AdminController::class, 'manageAdmins'])->name('admin.manage-admins');
        Route::get('/create-admin', [AdminController::class, 'manageAdmins'])->name('admin.create-admin');
        Route::get('/ban-admin/{id}',[AdminController::class, 'banAdmin'])->name('admin.ban-admin');
        Route::get('/unban-admin/{id}',[AdminController::class, 'unbanAdmin'])->name('admin.unban-admin');
        Route::post('/change-admin-password',[AdminController::class, 'changeAdminPassword'])->name('admin.change-admin-password');
        Route::post('/add-admin',[AdminController::class, 'addAdmin'])->name('admin.add-admin');
    });


    Route::middleware(['admin.permission:Manage Subscriptions'])->group(function () {
        Route::get('/manage-subscriptions',[AdminController::class, 'manageSubscriptions'])->name('admin.manage-subscriptions');
        Route::get('/activate-subscription/{id}',[AdminController::class, 'activateSubscription'])->name('admin.activate-subscription');
        Route::get('/deactivate-subscription/{id}',[AdminController::class, 'deactivateSubscription'])->name('admin.deactivate-subscription');
        Route::get('/expire-subscription/{id}',[AdminController::class, 'expireSubscription'])->name('admin.expire-subscription');
        Route::get('/fail-subscription/{id}',[AdminController::class, 'failSubscription'])->name('admin.fail-subscription');
    });

    Route::middleware(['admin.permission:Manage Aminities'])->group(function () {
        Route::get('/manage-aminities',[AdminController::class, 'manageAminities'])->name('admin.manage-aminities');
        Route::get('/create-aminity', [AdminController::class, 'manageAminities'])->name('admin.create-aminity');
        Route::post('/add-aminity',[AdminController::class, 'addAminity'])->name('admin.add-aminity');
        Route::get('/edit-aminities/{id}',[AdminController::class, 'editAminities'])->name('admin.edit-aminity');
        Route::post('/update-aminity',[AdminController::class, 'updateAminity'])->name('admin.update-aminity');
        Route::get('/delete-aminities/{id}',[AdminController::class, 'deleteAminity'])->name('admin.delete-aminity');
    });

    Route::middleware(['admin.permission:Manage Property Types'])->group(function () {
        Route::get('/manage-property-type',[AdminController::class, 'managePropertyType'])->name('admin.manage-property-type');
        Route::get('/create-property-type', [AdminController::class, 'managePropertyType'])->name('admin.create-property-type');
        Route::post('/add-property-type',[AdminController::class, 'addPropertyType'])->name('admin.add-property-type');
        Route::get('/edit-property-type/{id}',[AdminController::class, 'editPropertyType'])->name('admin.edit-property-type');
        Route::post('/update-property-type',[AdminController::class, 'updatePropertyType'])->name('admin.update-property-type');
        Route::get('/delete-property-type/{id}',[AdminController::class, 'deletePropertyType'])->name('admin.delete-property-type');
    });

    Route::middleware(['admin.permission:Manage Testimonials'])->group(function () {
        Route::get('/manage-testimonials',[AdminController::class, 'manageTestimonials'])->name('admin.manage-testimonials');
        Route::get('/create-testimonial', [AdminController::class, 'manageTestimonials'])->name('admin.create-testimonial');
        Route::post('/add-testimonial',[AdminController::class, 'addTestimonial'])->name('admin.add-testimonial');
        Route::get('/edit-testimonial/{id}',[AdminController::class, 'editTestimonial'])->name('admin.edit-testimonial');
        Route::post('/update-testimonial',[AdminController::class, 'updateTestimonial'])->name('admin.update-testimonial');
        Route::get('/delete-testimonial/{id}',[AdminController::class, 'deleteTestimonial'])->name('admin.delete-testimonial');
    });

    Route::get('/geo-locations/parents', [\App\Http\Controllers\GeoLocationController::class, 'parents'])->name('admin.geo-locations.parents');
    foreach (['province'=>['Manage Provinces','manage-province'], 'district'=>['Manage Districts','manage-districts'],
        'commune'=>['Manage Communes','manage-communes'], 'village'=>['Manage Villages','manage-villages']] as $geoType => [$geoPermission, $geoLegacyPath]) {
        Route::middleware('admin.permission:'.$geoPermission)->group(function () use ($geoType, $geoLegacyPath) {
            $controller = \App\Http\Controllers\GeoLocationController::class;
            Route::get('/'.$geoLegacyPath, [$controller, 'legacyIndex'])->defaults('type', $geoType)->name('admin.'.$geoLegacyPath);
            Route::get('/geo-locations/'.$geoType.'/create', [$controller, 'create'])->defaults('type', $geoType)->name('admin.geo.'.$geoType.'.create');
            Route::post('/geo-locations/'.$geoType, [$controller, 'store'])->defaults('type', $geoType)->name('admin.geo.'.$geoType.'.store');
            Route::get('/geo-locations/'.$geoType.'/{id}/edit', [$controller, 'edit'])->whereNumber('id')->defaults('type', $geoType)->name('admin.geo.'.$geoType.'.edit');
            Route::put('/geo-locations/'.$geoType.'/{id}', [$controller, 'update'])->whereNumber('id')->defaults('type', $geoType)->name('admin.geo.'.$geoType.'.update');
        });
    }
    Route::middleware('admin.permission:Manage Provinces')->group(function () {
        Route::get('/edit-province/{id}', [\App\Http\Controllers\GeoLocationController::class, 'edit'])->whereNumber('id')->defaults('type', 'province')->name('admin.edit-province');
        Route::post('/update-province', [\App\Http\Controllers\GeoLocationController::class, 'legacyUpdateProvince'])->name('admin.update-province');
    });

    Route::middleware(['admin.permission:Manage Rental Type'])->group(function () {
        Route::get('/manage-rental-type',[AdminController::class, 'manageRentalType'])->name('admin.manage-rental-type');
        Route::get('/create-rental-type', [AdminController::class, 'manageRentalType'])->name('admin.create-rental-type');
        Route::post('/add-rental-type',[AdminController::class, 'addRentalType'])->name('admin.add-rental-type');
        Route::get('/edit-rental-type/{id}',[AdminController::class, 'editRentalType'])->name('admin.edit-rental-type');
        Route::post('/update-rental-type',[AdminController::class, 'updateRentalType'])->name('admin.update-rental-type');
        Route::get('/delete-rental-type/{id}',[AdminController::class, 'deleteRentalType'])->name('admin.delete-rental-type');
    });

    Route::middleware(['admin.permission:Manage Contract Types'])->group(function () {
        Route::get('/manage-contract-type',[AdminController::class, 'manageContractType'])->name('admin.manage-contract-type');
        Route::get('/create-contract-type', [AdminController::class, 'manageContractType'])->name('admin.create-contract-type');
        Route::post('/add-contract-type',[AdminController::class, 'addContractType'])->name('admin.add-contract-type');
        Route::get('/edit-contract-type/{id}',[AdminController::class, 'editContractType'])->name('admin.edit-contract-type');
        Route::post('/update-contract-type',[AdminController::class, 'updateContractType'])->name('admin.update-contract-type');
        Route::get('/delete-contract-type/{id}',[AdminController::class, 'deleteContractType'])->name('admin.delete-contract-type');
    });

    Route::middleware(['admin.permission:Manage Plans'])->group(function () {
        Route::get('/manage-plans',[AdminController::class, 'managePlans'])->name('admin.manage-plans');
        Route::get('/add-plan',[AdminController::class, 'addNewPlan'])->name('admin.add-plan');
        Route::post('/add-plan',[AdminController::class, 'addPlan'])->name('admin.insert-plan');
        Route::get('/activate-plan/{id}',[AdminController::class, 'activatePlan'])->name('admin.activate-plan');
        Route::get('/mark-inactive-plan/{id}',[AdminController::class, 'inactivePlan'])->name('admin.mark-inactive-plan');
        Route::get('/edit-plan/{id}',[AdminController::class, 'editPlan'])->name('admin.edit-plan');
        Route::post('/update-plan',[AdminController::class, 'updatePlan'])->name('admin.update-plan');
        Route::get('/delete-plan/{id}',[AdminController::class, 'deletePlan'])->name('admin.delete-plan');
    });

    Route::middleware(['admin.permission:Manage Rentals'])->group(function () {
        Route::get('/manage-rentals',[AdminController::class, 'manageRentals'])->name('admin.manage-rentals');

        Route::get('/post-rental', [AdminController::class,'postRental'] )->name('admin.post-rental');
        Route::get('/post-new-rental/{type}', [AdminController::class,'postNewRental'] )->name('admin.post-new-rental');
        Route::post('/post-rental', [AdminController::class,'submitRental'] )->name('admin.submit-rental');

        Route::get('/edit-rental/{property:slug}',[AdminController::class, 'editRental'])->name('admin.edit-rental');
        Route::post('/update-rental',[AdminController::class, 'updateRental'])->name('admin.update-rental');
        Route::get('/delete-rental/{id}',[AdminController::class, 'deleteRental'])->name('admin.delete-rental');
        Route::get('/reject-rental/{id}',[AdminController::class, 'rejectRental'])->name('admin.reject-rental');
        Route::get('/verify-rental/{id}',[AdminController::class, 'verifyRental'])->name('admin.verify-rental');
        Route::get('/feature-rental/{id}',[AdminController::class, 'featureRental'])->name('admin.feature-rental');
        Route::get('/unfeature-rental/{id}',[AdminController::class, 'unfeatureRental'])->name('admin.unfeature-rental');
        route::post('delete-file',[AdminController::class,'deleteFile'])->name('admin.deleteFile');
    });

    Route::middleware(['admin.permission:Manage Other Rentals'])->group(function () {
        Route::get('/manage-other-rentals',[AdminController::class, 'manageOtherRentals'])->name('admin.manage-other-rentals');

        Route::get('/post-other-rental', [AdminController::class,'postOtherRental'] )->name('admin.post-other-rental');
        Route::get('/post-new-other-rental/{type}', [AdminController::class,'postNewOtherRental'] )->name('admin.post-new-other-rental');
        Route::post('/post-other-rental', [AdminController::class,'submitOtherRental'] )->name('admin.submit-other-rental');


        Route::get('/edit-other-rental/{rental:slug}',[AdminController::class, 'editOtherRental'])->name('admin.edit-other-rental');
        Route::post('/update-other-rental',[AdminController::class, 'updateOtherRental'])->name('admin.update-other-rental');
        Route::get('/delete-other-rental/{id}',[AdminController::class, 'deleteOtherRental'])->name('admin.delete-other-rental');
        Route::get('/reject-other-rental/{id}',[AdminController::class, 'rejectOtherRental'])->name('admin.reject-other-rental');
        Route::get('/verify-other-rental/{id}',[AdminController::class, 'verifyOtherRental'])->name('admin.verify-other-rental');
        Route::get('/feature-other-rental/{id}',[AdminController::class, 'featureOtherRental'])->name('admin.feature-other-rental');
        Route::get('/unfeature-other-rental/{id}',[AdminController::class, 'unfeatureOtherRental'])->name('admin.unfeature-other-rental');
        route::post('delete-rental-file',[AdminController::class,'deleteRentalFile'])->name('admin.deleteRentalFile');
    });

    Route::middleware(['admin.permission:Manage Settings'])->group(function () {
        Route::get('/edit-settings',[AdminController::class, 'editSettings'])->name('admin.edit-settings');
        Route::post('/update-settings',[AdminController::class, 'updateSettings'])->name('admin.update-settings');
    });

    Route::middleware(['admin.permission:Manage Appointments'])->group(function () {
        Route::get('/view-appointments',[AdminController::class, 'viewAppointments'])->name('admin.view-appointments');
    });

    Route::middleware(['admin.permission:Manage Roles & Permissions'])->group(function () {
        Route::get('/manage-roles',[AdminController::class, 'manageRoles'])->name('admin.manage-roles');
        Route::get('/add-role',[AdminController::class, 'addRole'])->name('admin.add-role');
        Route::post('/insert-role',[AdminController::class, 'insertRole'])->name('admin.insert-role');
        Route::get('/edit-role/{id}',[AdminController::class, 'editRole'])->name('admin.edit-role');
        Route::post('/update-role',[AdminController::class, 'updateRole'])->name('admin.update-role');
        Route::get('/delete-role/{id}',[AdminController::class, 'deleteRole'])->name('admin.delete-role');
    });

    Route::middleware(['admin.permission:Manage Payments'])->group(function () {
        Route::get('/manage-payments', [AdminController::class, 'pendingPayments'])->name('admin.manage-payments');
        Route::get('/payment/approve/{id}', [AdminController::class, 'approvePayment'])->name('admin.payment.approve');
        Route::get('/payment/reject/{id}', [AdminController::class, 'rejectPayment'])->name('admin.payment.reject');
    });

});

/*
|---------------------------------------------------------------------------|
| Auth Routes                                                               |
|---------------------------------------------------------------------------|
*/
Route::get('/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/register', [AuthController::class,'register'] )->name('auth.register');
Route::post('/login', [AuthController::class,'login'] )->name('auth.login');
Route::get('/login', [AuthController::class,'mainLogin'] )->name('login');
Route::get('/forgot-password', [AuthController::class,'forgotPassword'] )->name('auth.forgot-password');
Route::post('/forgot-password', [AuthController::class,'sendForgotPassword'] )->name('auth.forget-password');
Route::get('/reset-password/{token}', [AuthController::class,'resetPassword'] )->name('auth.reset-password');
Route::post('/reset-password', [AuthController::class,'recoverPassword'] )->name('auth.recover-password');
Route::get('auth/{provider}/redirect', [AuthController::class, 'redirectToProvider'])->name('auth.login-with');
Route::get('auth/{provider}/callback', [AuthController::class, 'handleProviderCallback'])->name('auth.login-from');

Route::get('/admin', [AuthController::class,'admin'] )->name('auth.admin');
Route::get('admin/login', [AuthController::class,'adminLogin'] )->name('auth.admin-login');
Route::post('admin/login', [AuthController::class,'verifyAdmin'] )->name('auth.verify-admin');
Route::get('admin/logout', [AuthController::class,'Adminlogout'] )->name('admin.logout');

//QR Code Payment
Route::get('payment/manual/{plan}/{price}', [App\Http\Controllers\UserController::class, 'manualPayment'])->name('user.payment.manual');
Route::post('/payment/manual/submit', [UserController::class, 'manualSubmit'])->name('user.payment.manual.submit');

// // Page
// Route::get('/pending-payments', [AdminController::class, 'pendingPayments'])->name('admin.pending-payments');

// // Actions
// Route::get('/payment/approve/{id}', [AdminController::class, 'approvePayment'])->name('admin.payment.approve');
// Route::get('/payment/reject/{id}', [AdminController::class, 'rejectPayment'])->name('admin.payment.reject');

