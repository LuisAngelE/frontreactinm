<?php

namespace App\Http\Controllers\Documentacion;

use OpenApi\Annotations as OA;

/**
 * @OA\Get(
 *     path="/api/indexInm/{id}",
 *     summary="Obtener usuarios inmobiliarios por ID de usuario propietario",
 *     tags={"Usuarios Inmobiliarios"},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del usuario propietario",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Lista de usuarios inmobiliarios con imagen de perfil",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="array", @OA\Items(
 *                 @OA\Property(property="id", type="integer"),
 *                 @OA\Property(property="name", type="string"),
 *                 @OA\Property(property="image", type="string", example="https://mibien.s3.us-east-2.amazonaws.com/imagen.jpg"),
 *                 @OA\Property(property="owner", type="object",
 *                     @OA\Property(property="id", type="integer"),
 *                     @OA\Property(property="name", type="string")
 *                 )
 *             ))
 *         )
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/registerUserInm",
 *     summary="Crear usuario inmobiliario",
 *     tags={"Usuarios Inmobiliarios"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name", "last_name", "email", "password", "phone_number", "type_user", "user_id"},
 *             @OA\Property(property="name", type="string"),
 *             @OA\Property(property="last_name", type="string"),
 *             @OA\Property(property="email", type="string", format="email", example="juan@example.com.mx"),
 *             @OA\Property(property="phone_number", type="string"),
 *             @OA\Property(property="type_user", type="integer", example=5),
 *             @OA\Property(property="user_id", type="integer", example=12),
 *             @OA\Property(property="password", type="string", example="password123"),
 *             @OA\Property(property="password_confirmation", type="string", example="password123")
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Usuario creado con token de acceso"
 *     ),
 *     @OA\Response(
 *         response=409,
 *         description="Email ya registrado"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/editUserInm/{id}",
 *     summary="Actualizar usuario inmobiliario",
 *     tags={"Usuarios Inmobiliarios"},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name", "last_name", "email", "password", "phone_number", "type_user", "user_id"},
 *             @OA\Property(property="name", type="string"),
 *             @OA\Property(property="last_name", type="string"),
 *             @OA\Property(property="email", type="string", format="email", example="juan@example.com.mx"),
 *             @OA\Property(property="phone_number", type="string"),
 *             @OA\Property(property="type_user", type="integer", example=5),
 *             @OA\Property(property="user_id", type="integer", example=12),
 *             @OA\Property(property="password", type="string", example="password123"),
 *             @OA\Property(property="password_confirmation", type="string", example="password123")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Usuario actualizado correctamente"
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Datos inválidos"
 *     )
 * )
 *
 * @OA\Delete(
 *     path="/api/destroyUserInm/{id}",
 *     summary="Eliminar asesor inmobiliario",
 *     tags={"Usuarios Inmobiliarios"},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del asesor a eliminar",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Asesor eliminado con éxito"
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="No se puede eliminar porque tiene propiedades asociadas"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Asesor no encontrado"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/countAsesores",
 *     summary="Contar asesores registrados (admin)",
 *     tags={"Usuarios Inmobiliarios"},
 *     @OA\Response(
 *         response=200,
 *         description="Conteo total de asesores",
 *         @OA\JsonContent(
 *             @OA\Property(property="count", type="integer", example=42)
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/countAse/{id}",
 *     summary="Contar asesores por inmobiliaria",
 *     tags={"Usuarios Inmobiliarios"},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del usuario inmobiliaria",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Conteo de asesores asociados",
 *         @OA\JsonContent(
 *             @OA\Property(property="count", type="integer", example=8)
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/countPropertyInm/{id}",
 *     summary="Contar todas las propiedades de un usuario inmobiliario",
 *     tags={"Propiedades"},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del usuario inmobiliario",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Conteo total de propiedades",
 *         @OA\JsonContent(
 *             @OA\Property(property="count", type="integer", example=15)
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/countRentInm/{id}",
 *     summary="Contar propiedades en renta de un usuario inmobiliario",
 *     tags={"Propiedades"},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del usuario inmobiliario",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Cantidad de propiedades en renta",
 *         @OA\JsonContent(
 *             @OA\Property(property="propertiesForRent", type="integer", example=6)
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/countVentInm/{id}",
 *     summary="Contar propiedades en venta de un usuario inmobiliario",
 *     tags={"Propiedades"},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del usuario inmobiliario",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Cantidad de propiedades en venta",
 *         @OA\JsonContent(
 *             @OA\Property(property="propertiesForSale", type="integer", example=9)
 *         )
 *     )
 * )
 */

class UserInm {}
