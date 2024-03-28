<?php

use App\Http\Controllers\AditionalPropertiesController;
use App\Http\Controllers\View3DController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\VerifyAccount;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RuleController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\UserInmController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*Endpoinst para el crud de usuario*/

Route::get('/me', [AuthController::class, 'me']);
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/registerMovil', [AuthController::class, 'registerMovil']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::post('/profile/image/update', [AuthController::class, 'updateProfileImage']);
Route::post('/resetPassword', [AuthController::class, 'resetPassword']);
Route::post('/forgotPassword', [AuthController::class, 'forgotPassword']);
Route::put('/updateProfile', [AuthController::class, 'updateProfile']);

/*Endpoinst de para saber los estados y municipios*/
Route::get('states/municipalities/{state_id}', [\App\Http\Controllers\StateController::class, 'getMunicipalitiesByState']);
Route::get('states', [StateController::class, 'index']);

/*Endpoin para saber si es renta, venta o ambos*/
Route::get('sale/rules', RuleController::class);

/*Estos endpoinst sirven para contactar al propietario de las casas */
Route::get('visit', [BookingController::class, 'index']);
Route::get('/visitTypeUser/{id}', [BookingController::class, 'indexTypeUser']);
Route::post('property/book', [BookingController::class, 'store']);
Route::post('bookMovil', [BookingController::class, 'storeMovil']);
Route::delete('visitDestroy/{id}', [BookingController::class, 'destroy']);

/*Endpoint para subir image*/
Route::post('property/images/{property_id}', [PropertyController::class, 'uploadImage']);

/*Endpoint para obtener el status como pendiente del inmubeble*/
Route::get('pending/properties', [PropertyController::class, 'getPendingProperties']);
Route::get('pending/propertiesuser/{id}', [PropertyController::class, 'getPendingPropertiesuser']);
Route::post('properties/upload/image/', [PropertyController::class, 'saveImageProperty']);
Route::resource('allProperty', PropertyController::class);
Route::post('/deleteImage', [PropertyController::class, 'deleteImage']);

/*Endpoint para obtener el status como publico del inmubeble*/
Route::post('/properties/{propertyId}/publish', [PropertyController::class, 'publishProperty']);

/*Endpoint para obtener las propiedades con status publico*/
Route::get('/approve-properties', [PropertyController::class, 'Approve']);

/*Endpoint para regresar el status como pendiente del inmubeble*/
Route::post('/properties/{propertyId}/pending', [PropertyController::class, 'BackPublishProperty']);

/*Endpont para actulizar los datos del inmueble*/
Route::post('/update/p/{id}', [PropertyController::class, 'update']);

/**Endpoint para index de propiedades por usuario */
Route::get('/propertiesPerUser/{id}', [PropertyController::class, 'IndexPerTypeUser']);
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    $user = $request->user();

    return response()->json([
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'type_user' => $user->type_user,
        'phone' => $user->phone_number,
    ]);
});

/*Endpoints para mostrar propiedades o inmuebles y usuarios en general*/
Route::resource('properties', PropertyController::class);
Route::resource('users', UserController::class);
Route::put('/updateTypeUser/{id}', [UserController::class, 'updateTypeUser']);

/*Endpoints para categorias y servicios*/
Route::apiResources([
    'categories' => CategoryController::class,
    'services' => ServiceController::class,
]);

/*Endpoints que muestra el total de usuarios,propiedades, cuantas son de renta y venta*/
Route::get('/countUser', [UserController::class, 'countUser']);
Route::get('/countProperty', [PropertyController::class, 'countProperty']);
Route::get('/countRent', [PropertyController::class, 'countRent']);
Route::get('/countVent', [PropertyController::class, 'countVent']);
Route::get('/CountTotal', [PropertyController::class, 'CountTotal']);

/*Endpoints que se usan para el usuario - verificar cuenta*/
Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('/verify-account', [VerifyAccount::class, 'sendCodeByEmail']);
    Route::post('verify-account-check', [VerifyAccount::class, 'verifyCode']);
});

/**Endpoints para agregar los serivicos de la propiedad */
Route::post('/AditionalService', [AditionalPropertiesController::class, 'store']);
Route::delete('/AditionalService/{id}', [AditionalPropertiesController::class, 'destroy']);

/**Endpoints para agregar la vista 3D de la propiedad */
Route::post('/View3D', [View3DController::class, 'store']);
Route::delete('/View3D/{id}', [View3DController::class, 'destroy']);

/**Endpoints para admin React */
Route::get('/propertiesAdmin', [PropertyController::class, 'indexAdmin']);
Route::get('/showAdmin/{id}', [PropertyController::class, 'showAdmin']);

Route::get('/generatePDF/{id}', [PropertyController::class, 'generatePDF']);

/**Endpoints para admin React para usuarios de inmobiliaria */
Route::get('/indexInm/{id}', [UserInmController::class, 'index']);
Route::post('/registerUserInm', [UserInmController::class, 'create']);
Route::post('/editUserInm/{id}', [UserInmController::class, 'update']);
Route::delete('/destroyUserInm/{id}', [UserInmController::class, 'destroy']);
