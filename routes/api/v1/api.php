<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('/auth')->group(function() {
    Route::post('/get_token', 'App\Http\Controllers\api\v1\AuthController@getToken');
    Route::post('/register', 'App\Http\Controllers\api\v1\AuthController@register');
    Route::post('/recover-password', 'App\Http\Controllers\api\v1\AuthController@recoverPassword');
    Route::post('/reset-password', 'App\Http\Controllers\api\v1\AuthController@resetPassword')->middleware(['auth:api', 'scopes:user:reset-password']);
});

Route::prefix('/user')->group(function() {
    Route::post('/profile', 'App\Http\Controllers\api\v1\ProfileController@store')->middleware(['auth:api', 'scopes:profile:create']);
    Route::get('/profile', 'App\Http\Controllers\api\v1\ProfileController@show')->middleware(['auth:api', 'scopes:profile:get']);
    Route::patch('/profile', 'App\Http\Controllers\api\v1\ProfileController@update')->middleware(['auth:api', 'scopes:profile:update']);
    Route::post('/profile/icon', 'App\Http\Controllers\api\v1\ProfileIconController@store')->middleware(['auth:api', 'scopes:profile:icon:create']);
    Route::get('/profile/icon', 'App\Http\Controllers\api\v1\ProfileIconController@index')->middleware(['auth:api', 'scopes:profile:icon:list']);
    Route::patch('/profile/icon', 'App\Http\Controllers\api\v1\ProfileController@updateIcon')->middleware(['auth:api', 'scopes:profile:icon:update']);
    Route::get('/notification-settings', 'App\Http\Controllers\api\v1\NotificationSettingsController@show')->middleware(['auth:api', 'scopes:notification-settings:get']);
    Route::patch('/notification-settings', 'App\Http\Controllers\api\v1\NotificationSettingsController@update')->middleware(['auth:api', 'scopes:notification-settings:update']);
    Route::post('/update-password', 'App\Http\Controllers\api\v1\ProfileController@updatePassword')->middleware(['auth:api', 'scopes:user:update-password']);
});

Route::prefix('/pet')->group(function() {
    Route::get('', 'App\Http\Controllers\api\v1\PetController@index')->middleware(['auth:api', 'scopes:pet:list']);
    Route::post('', 'App\Http\Controllers\api\v1\PetController@store')->middleware(['auth:api', 'scopes:pet:create']);
    Route::get('/{pet_id}', 'App\Http\Controllers\api\v1\PetController@show')->middleware(['auth:api', 'scopes:pet:get']);
    Route::patch('/{pet_id}', 'App\Http\Controllers\api\v1\PetController@update')->middleware(['auth:api', 'scopes:pet:update']);

    Route::prefix('/{pet_id}/experience')->group(function() {
        Route::patch('', 'App\Http\Controllers\api\v1\PetController@updateExperience')->middleware(['auth:api', 'scopes:pet:update']);
    });

    Route::prefix('/{pet_id}/medication')->group(function() {
        Route::get('', 'App\Http\Controllers\api\v1\MedicationController@index')->middleware(['auth:api', 'scopes:pet:get']);
    });

    Route::prefix('/{pet_id}/vaccination')->group(function() {
        Route::get('', 'App\Http\Controllers\api\v1\VaccinationController@index')->middleware(['auth:api', 'scopes:pet:get']);
        Route::get('/download', 'App\Http\Controllers\api\v1\VaccinationController@downloadVaccinationRecord')->middleware(['auth:api', 'scopes:pet:get']);
    });

    Route::prefix('/{pet_id}/visit')->group(function() {
        Route::get('', 'App\Http\Controllers\api\v1\VisitController@index')->middleware(['auth:api', 'scopes:pet:get-visit']);
        Route::get('/{consult_id}', 'App\Http\Controllers\api\v1\VisitController@get')->middleware(['auth:api', 'scopes:pet:get-visit']);
        Route::get('/{consult_id}/download', 'App\Http\Controllers\api\v1\VisitController@download')->middleware(['auth:api', 'scopes:pet:get-visit']);
    });

    Route::prefix('/{pet_id}/pre-visit-plan')->group(function() {
        Route::get('', 'App\Http\Controllers\api\v1\PetController@showPreVisitPlan')->middleware(['auth:api', 'scopes:pet:list']);
        Route::get('/download', 'App\Http\Controllers\api\v1\PetController@downloadPreVisitPlan')->middleware(['auth:api', 'scopes:pet:list']);
    });

    Route::prefix('/{pet_id}/insurance')->group(function() {
        Route::post('', 'App\Http\Controllers\api\v1\PetInsuranceController@store')->middleware(['auth:api', 'scopes:pet-insurance:create']);
        Route::get('', 'App\Http\Controllers\api\v1\PetInsuranceController@show')->middleware(['auth:api', 'scopes:pet-insurance:get']);
        Route::patch('', 'App\Http\Controllers\api\v1\PetInsuranceController@update')->middleware(['auth:api', 'scopes:pet-insurance:update']);
        Route::delete('', 'App\Http\Controllers\api\v1\PetInsuranceController@delete')->middleware(['auth:api', 'scopes:pet-insurance:delete']);
    });

    Route::prefix('/{pet_id}/membership-plan')->group(function() {
        Route::get('', 'App\Http\Controllers\api\v1\PetMembershipPlanController@index')->middleware(['auth:api', 'scopes:pet:get']);
        Route::post('', 'App\Http\Controllers\api\v1\PetMembershipPlanController@store')->middleware(['auth:api', 'scopes:pet-membership-plan:store']);
    });
});

Route::get('pet-species', 'App\Http\Controllers\api\v1\PetSpeciesController@index')->middleware(['auth:api', 'scopes:pet-species:list']);
Route::get('pet-breeds', 'App\Http\Controllers\api\v1\PetBreedsController@index')->middleware(['auth:api', 'scopes:pet-breeds:list']);
Route::get('pet-sexes', 'App\Http\Controllers\api\v1\PetSexesController@index')->middleware(['auth:api', 'scopes:pet-sexes:list']);
Route::get('pet-traits', 'App\Http\Controllers\api\v1\PetTraitsController@index');
Route::get('pet-calming-options', 'App\Http\Controllers\api\v1\PetCalmingOptionsController@index');
Route::get('membership-plan', 'App\Http\Controllers\api\v1\MembershipPlanController@index');

Route::prefix('/location')->group(function() {
    Route::get('', 'App\Http\Controllers\api\v1\LocationsController@index');
});

Route::prefix('/appointment-type')->group(function() {
    Route::get('', 'App\Http\Controllers\api\v1\AppointmentTypeController@index');
    Route::get('/{type_id}/availability', 'App\Http\Controllers\api\v1\AppointmentTypeController@getAvailability');
});

Route::prefix('/media')->group(function() {
    Route::post('/upload-user-profile-image', 'App\Http\Controllers\api\v1\MediaController@uploadUserProfileImage')->middleware(['auth:api', 'scopes:media:upload']);
    Route::post('/upload-pet-profile-image', 'App\Http\Controllers\api\v1\MediaController@uploadPetProfileImage')->middleware(['auth:api', 'scopes:media:upload']);
});

Route::prefix('/appointment')->group(function() {
    Route::get('', 'App\Http\Controllers\api\v1\AppointmentController@index')->middleware(['auth:api', 'scopes:appointment:list']);
    Route::post('', 'App\Http\Controllers\api\v1\AppointmentController@store')->middleware(['auth:api', 'scopes:appointment:create']);
    Route::get('/{appointment_id}', 'App\Http\Controllers\api\v1\AppointmentController@show')->middleware(['auth:api', 'scopes:appointment:get']);
    Route::patch('/{appointment_id}', 'App\Http\Controllers\api\v1\AppointmentController@update')->middleware(['auth:api', 'scopes:appointment:update']);
    Route::post('/cancel', 'App\Http\Controllers\api\v1\AppointmentController@cancel')->middleware(['auth:api', 'scopes:appointment:cancel']);

    Route::prefix('/{appointment_id}/check-in')->group(function() {
        Route::patch('', 'App\Http\Controllers\api\v1\AppointmentController@updateCheckIn')->middleware(['auth:api', 'scopes:appointment:update']);
    });
});

Route::prefix('/medication')->group(function() {
    Route::get('/{medication_id}', 'App\Http\Controllers\api\v1\MedicationController@show')->middleware(['auth:api', 'scopes:pet:get']);
    Route::post('/{medication_id}/request_communication', 'App\Http\Controllers\api\v1\MedicationController@requestCommunication')->middleware(['auth:api', 'scopes:pet:get']);
});

Route::prefix('/vaccination')->group(function() {
    Route::get('/{vaccination_id}', 'App\Http\Controllers\api\v1\VaccinationController@show')->middleware(['auth:api', 'scopes:pet:get']);
});

Route::prefix('/resource')->group(function() {
    Route::get('/{resource_id}/availability', 'App\Http\Controllers\api\v1\ResourceController@getAvailability')->middleware(['auth:api', 'scopes:resource:get-availability']);
});

Route::prefix('/payment')->group(function() {
    Route::get('', 'App\Http\Controllers\api\v1\PaymentController@index')->middleware(['auth:api', 'scopes:payment:get']);

    Route::prefix('/payment_method')->group(function() {
        Route::post('', 'App\Http\Controllers\api\v1\PaymentController@createPaymentMethod')->middleware(['auth:api', 'scopes:profile:payment']);
        Route::get('list', 'App\Http\Controllers\api\v1\PaymentController@listPaymentMethods')->middleware(['auth:api', 'scopes:profile:payment']);
        Route::delete('{method_id}', 'App\Http\Controllers\api\v1\PaymentController@deletePaymentMethod')->middleware(['auth:api', 'scopes:profile:payment']);
    });

    Route::post('/pay_invoice', 'App\Http\Controllers\api\v1\PaymentController@postInvoicePayment')->middleware(['auth:api', 'scopes:profile:payment']);
    Route::post('/processed_webhook', 'App\Http\Controllers\api\v1\PaymentController@paymentProcessedWebhook');
});

Route::prefix('/notification')->group(function() {
    Route::get('', 'App\Http\Controllers\api\v1\NotificationController@index')->middleware(['auth:api', 'scopes:notifications:handle']);
    Route::post('/device', 'App\Http\Controllers\api\v1\NotificationController@addDevice')->middleware(['auth:api', 'scopes:notifications:handle']);
    Route::post('/{notification_id}', 'App\Http\Controllers\api\v1\NotificationController@read')->middleware(['auth:api', 'scopes:notifications:handle']);
    Route::delete('/device/{device_token}', 'App\Http\Controllers\api\v1\NotificationController@deleteDevice')->middleware(['auth:api', 'scopes:notifications:handle']);
});

Route::prefix('/invoice')->group(function() {
    Route::get('/{invoice_id}', 'App\Http\Controllers\api\v1\InvoiceController@show')->middleware(['auth:api', 'scopes:payment:get']);
});

Route::post('/contact_us', 'App\Http\Controllers\api\v1\CommonController@contactUs');

Route::prefix('/report')->group(function () {
    Route::post('/total_parents', 'App\Http\Controllers\api\v1\ReportController@totalPetParents')->middleware(['auth:api', 'scopes:report:get']);
    Route::post('/total_pets', 'App\Http\Controllers\api\v1\ReportController@totalPets')->middleware(['auth:api', 'scopes:report:get']);
    Route::post('/total_memberships', 'App\Http\Controllers\api\v1\ReportController@totalMemberships')->middleware(['auth:api', 'scopes:report:get']);
    Route::post('/total_appointments', 'App\Http\Controllers\api\v1\ReportController@totalAppointments')->middleware(['auth:api', 'scopes:report:get']);
    Route::post('/subscription_revenue', 'App\Http\Controllers\api\v1\ReportController@subscriptionRevenue')->middleware(['auth:api', 'scopes:report:get']);
});
