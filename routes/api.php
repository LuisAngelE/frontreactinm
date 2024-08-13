<?php

use App\Http\Controllers\AditionalPropertiesController;
use App\Http\Controllers\View3DController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\VerifyAccount;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\consultationController;
use App\Http\Controllers\ModulsController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ReportBookingController;
use App\Http\Controllers\RuleController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\UserInmController;
use App\Models\Moduls;
use App\Models\ReportBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


// Endpoin para subir las imagenes de las propiedades
Route::post('/property/images/{property_id}', [PropertyController::class, 'uploadImage']);
// Endpoin para obtener el status pendiente de la propiedad del admin
Route::get('/pending/properties', [PropertyController::class, 'getPendingProperties']);
// Endpoin para obtener el status pendiente de la propiedad del tipo de usuario
Route::get('/pending/propertiesuser/{id}', [PropertyController::class, 'getPendingPropertiesuser']);
// Endpoin para eliminar las imagenes de las propiedades
Route::delete('/deleteImage', [PropertyController::class, 'deleteImage']);
// Endpoin para obtener el status publico de la propiedad del admin
Route::post('/properties/{propertyId}/publish', [PropertyController::class, 'publishProperty']);
// Endpoin para regresar el status como pendiente de la propiedad
Route::post('/properties/{propertyId}/pending', [PropertyController::class, 'BackPublishProperty']);
// Endpont para actulizar los datos de la propiedad
Route::post('/update/p/{id}', [PropertyController::class, 'update']);
// Endpoin para el index de las propiedades por tipo de usuario 
Route::get('/propertiesPerUser/{id}', [PropertyController::class, 'IndexPerTypeUser']);
// Endpoin para contar todas las propiedades en el sistema 
Route::get('/countProperty', [PropertyController::class, 'countProperty']);
// Endpoin para contar todas las propiedades en renta
Route::get('/countRent', [PropertyController::class, 'countRent']);
// Endpoin para contar todas las propiedades en venta
Route::get('/countVent', [PropertyController::class, 'countVent']);
// Endpoint para mostrar todas las propiedad para el admin
Route::get('/propertiesAdmin', [PropertyController::class, 'indexAdmin']);
// Endpoint para mostrar mas detalles de las propiedades 
Route::get('/showAdmin/{id}', [PropertyController::class, 'showAdmin']);
// Endpoint para descargar ficha tecnica de la propiedad
Route::get('/generatePDF/{id}', [PropertyController::class, 'generatePDF']);
// Ruta resorurce para entrar a cualquier Endpoin index, store, etc
Route::resource('/properties', PropertyController::class);

// Endpoin para pasar al status vendida
Route::post('/sold/{id}', [PropertyController::class, 'SOLD']);
// Endpoin para regresar de vendida a publicada
Route::post('/SoldToPublished/{id}', [PropertyController::class, 'SoldToPublished']);
// Endpoin para ver las propiedades vendidas
Route::get('/getSOLD', [PropertyController::class, 'getSOLD']);
// Endpoin para ver las propiedades vendidas por tipo de usuario 
Route::get('/getSOLDTypeUser/{id}', [PropertyController::class, 'getSOLDTypeUser']);

// Endpoin para pasar al status rentada
Route::post('/rented/{id}', [PropertyController::class, 'RENTED']);
// Endpoin para regresar de vendida a publicada
Route::post('/RentedToPublished/{id}', [PropertyController::class, 'RentedToPublished']);
// Endpoin para ver las propiedades rentadas
Route::get('/getRENTED', [PropertyController::class, 'getRENTED']);
// Endpoin para ver las propiedades rentadas por tipo de usuario 
Route::get('/getRENTEDTypeUser/{id}', [PropertyController::class, 'getRENTEDTypeUser']);


// Endpoin para el perfil de usuario
Route::get('/me', [AuthController::class, 'me']);
// Endpoin para loguear al usuario
Route::post('/login', [AuthController::class, 'login'])->name('login');
// Endpoin para registrar al usuario
Route::post('/register', [AuthController::class, 'register']);
// Endpoin para registrar al usuario en la Aplicacion Movil
Route::post('/registerMovil', [AuthController::class, 'registerMovil']);
// Endpoin para desloguear al usuario 
Route::post('/logout', [AuthController::class, 'logout']);
// Endpoin para desloguear al usuario 
Route::post('/profile/image/update', [AuthController::class, 'updateProfileImage']);
// Endpoin para cambiar la contraseña del usuario
Route::post('/resetPassword', [AuthController::class, 'resetPassword']);
// Endpoin para recuperar la contraseña del usuario
Route::post('/forgotPassword', [AuthController::class, 'forgotPassword']);
// Endpoin para editar la informacion del usuario autenticado
Route::put('/updateProfile', [AuthController::class, 'updateProfile']);
// Endpoin para la alta de la visita y crea un usuario
Route::post('/property/book', [AuthController::class, 'store']);


// Endpoin para mostrar las visitas del admin 
Route::get('/visitPending', [BookingController::class, 'indexPending']);
// Endpoin para mostrar las visitas por tipo de usuario
Route::get('/visitTypeUserPending/{id}', [BookingController::class, 'indexTypeUserPending']);
// Endpoin para mostrar las visitas del cliente admin
Route::get('/indexClient', [BookingController::class, 'indexClient']);
// Endpoin para mostrar las visitas del cliente por tipo de usuario
Route::get('/indexTypeUserClient/{id}', [BookingController::class, 'indexTypeUserClient']);
//Endpoint para show de visita
Route::get('/showVisit/{id}', [BookingController::class, 'showVisit']);
// Endpoin para la alta de la visita en la aplicacion movil 
Route::post('/bookMovil', [BookingController::class, 'store']);
// Endpoin para la alta de la visita en la aplicacion movil 
Route::post('/bookEdit/{id}', [BookingController::class, 'update']);
// Endpoin para eliminar la visita 
Route::delete('/visitDestroy/{id}', [BookingController::class, 'destroy']);
// Endpoin para aprovar visitas
Route::post('/booking/approve/{id}', [BookingController::class, 'approveVisit']);
// Endpoin para revertir visitas aprobadas a pendientes
Route::post('/booking/revert/{id}', [BookingController::class, 'revertToPending']);
// Endpoin para pasar al status asistio
Route::post('/booking/Attended/{id}', [BookingController::class, 'markAsAttended']);
// Endpoin para pasar al status no asistio
Route::post('/booking/Assistance/{id}', [BookingController::class, 'markAsWithoutAssistance']);


// Endpoin que muestra los usuarios de las inmobiliarias
Route::get('/indexInm/{id}', [UserInmController::class, 'index']);
// Endpoin que crea usuarios para una inmobiliaria
Route::post('/registerUserInm', [UserInmController::class, 'create']);
// Endpoin que edita los usuarios de la inmobiliaria
Route::post('/editUserInm/{id}', [UserInmController::class, 'update']);
// Endpoin que elimina los usuarios de la inmobiliaria
Route::delete('/destroyUserInm/{id}', [UserInmController::class, 'destroy']);
// Endpoin que cuenta cuantos asesores hay registrados para admin
Route::get('/countAsesores', [UserInmController::class, 'countAsesores']);
// Endpoin que cuenta cuantos asesores hay registrados por inmobiliaria
Route::get('/countAse/{id}', [UserInmController::class, 'countAse']);
// Endpoin para contar todas las propiedades en el sistema 
Route::get('/countPropertyInm/{id}', [UserInmController::class, 'countPropertyInm']);
// Endpoin para contar todas las propiedades en renta
Route::get('/countRentInm/{id}', [UserInmController::class, 'countRentInm']);
// Endpoin para contar todas las propiedades en venta
Route::get('/countVentInm/{id}', [UserInmController::class, 'countVentInm']);


// Endpoin para agregar los serivicos de la propiedad 
Route::post('/AditionalService', [AditionalPropertiesController::class, 'store']);
// Endpoin para editar los serivicos de la propiedad 
Route::put('/updateService/{id}', [AditionalPropertiesController::class, 'update']);
// Endpoin para eliminar los serivicos de la propiedad 
Route::delete('/deleteService/{id}', [AditionalPropertiesController::class, 'destroy']);


// Ruta resorurce de los usuarios para entrar a cualquier Endpoin index, store, etc
Route::resource('/users', UserController::class);
// Endpoin para editar la informacion de cualquier usuario
Route::put('/updateTypeUser/{id}', [UserController::class, 'updateTypeUser']);
// Endpoin que cuenta cuantos usuatios hay registrados 
Route::get('/countUser', [UserController::class, 'countUser']);
// Endpoin que trae los usuario por el tipo de usuario
Route::get('users/type/{type}', [UserController::class, 'getUsersByType']);


// Endpoin para agregar la vista 3D de la propiedad 
Route::post('/View3D', [View3DController::class, 'store']);
// Endpoin para eliminar la vista 3D de la propiedad 
Route::delete('/View3D/{id}', [View3DController::class, 'destroy']);
// Endpoin para saber si es renta o venta 
Route::get('/sale/rules', RuleController::class);


// Endpoinst para saber los estados y municipios
Route::get('/states/municipalities/{state_id}', [StateController::class, 'getMunicipalitiesByState']);
Route::get('/states', [StateController::class, 'index']);


// Endpoints para que el usuario verifique su cuenta
Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('/verify-account', [VerifyAccount::class, 'sendCodeByEmail']);
    Route::post('/verify-account-check', [VerifyAccount::class, 'verifyCode']);
});


// Endpoints para categorias y servicios
Route::apiResources([
    'categories' => CategoryController::class,
    'services' => ServiceController::class,
]);


// Endpoin que devuelve informacion del usuario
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


//Ruta para los modulos de la Aplicacion Movil
Route::resource('/moduls', ModulsController::class);
//Ruta para los reportes de las visitas
Route::resource('/reportBooking', ReportBookingController::class);
//Ruta para descargar PDF del reporte 
Route::get('/PDFReport/{id}', [ReportBookingController::class, 'generatePDF']);

//Ruta para solicitar que quiere ser asesor
Route::resource('/consultation', consultationController::class);
//Cambia el tipo de usuario a 3 Asesor
Route::get('/TypeUser/{id}', [consultationController::class, 'TypeUser']);
