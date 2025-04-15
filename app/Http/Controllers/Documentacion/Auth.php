<?php

namespace App\Http\Controllers\Documentacion;

use OpenApi\Annotations as OA;

/**
 * @OA\Post(
 *     path="/api/register",
 *     summary="Registrar nuevo usuario",
 *     tags={"Autenticación"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name","last_name","email","phone_number","password","type_user"},
 *             @OA\Property(property="name", type="string", example="Luis"),
 *             @OA\Property(property="last_name", type="string", example="Espinoza"),
 *             @OA\Property(property="email", type="string", format="email", example="luis@mail.com"),
 *             @OA\Property(property="phone_number", type="string", example="5551234567"),
 *             @OA\Property(property="password", type="string", format="password", example="12345678"),
 *             @OA\Property(property="type_user", type="integer", example=4)
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Usuario registrado correctamente"
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Error de validación"
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Error del servidor"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/property/book",
 *     summary="Registrar reserva de propiedad",
 *     tags={"Autenticación"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name","last_name","email","phone","message","property_id"},
 *             @OA\Property(property="name", type="string", example="Luis"),
 *             @OA\Property(property="last_name", type="string", example="Mendoza"),
 *             @OA\Property(property="email", type="string", format="email", example="luis@mail.com"),
 *             @OA\Property(property="phone", type="string", example="5551234567"),
 *             @OA\Property(property="message", type="string", example="Quiero agendar una visita."),
 *             @OA\Property(property="property_id", type="integer", example=23)
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Reserva creada correctamente"
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Error de validación"
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Error del servidor"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/registerMovil",
 *     summary="Registrar usuario móvil",
 *     tags={"Autenticación"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name","last_name","email","phone_number"},
 *             @OA\Property(property="name", type="string", example="Juan"),
 *             @OA\Property(property="last_name", type="string", example="Pérez"),
 *             @OA\Property(property="email", type="string", format="email", example="juan@mail.com"),
 *             @OA\Property(property="phone_number", type="string", example="5551234567")
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Usuario registrado correctamente"
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Error de validación"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/login",
 *     summary="Login de usuario",
 *     tags={"Autenticación"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"email", "password"},
 *             @OA\Property(property="email", type="string", example="yocomparto2080@gmail.com"),
 *             @OA\Property(property="password", type="string", example="password"),
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Login exitoso"
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Credenciales inválidas"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/logout",
 *     summary="Cerrar sesión del usuario autenticado",
 *     tags={"Autenticación"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Sesión cerrada exitosamente"
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="No autorizado"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/me",
 *     summary="Obtener perfil del usuario autenticado",
 *     tags={"Autenticación"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Información del perfil del usuario autenticado"
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="No autorizado"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/profile/image/update",
 *     summary="Actualizar imagen de perfil del usuario autenticado",
 *     tags={"Autenticación"},
 *     security={{"bearerAuth":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\MediaType(
 *             mediaType="multipart/form-data",
 *             @OA\Schema(
 *                 required={"image"},
 *                 @OA\Property(
 *                     property="image",
 *                     type="string",
 *                     format="binary",
 *                     description="Archivo de imagen (jpeg, png, jpg, gif, máximo 2MB)"
 *                 )
 *             )
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Imagen de perfil actualizada exitosamente"
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Errores de validación"
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="No autorizado"
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Error del servidor"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/resetPassword",
 *     summary="Actualizar la contraseña del usuario autenticado",
 *     tags={"Autenticación"},
 *     security={{"bearerAuth":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"password", "password_confirmation"},
 *             @OA\Property(property="password", type="string", format="password"),
 *             @OA\Property(property="password_confirmation", type="string", format="password")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="La contraseña ha sido cambiada correctamente"
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Errores de validación o contraseñas no coinciden"
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="No autorizado"
 *     )
 * )
 *
 * @OA\Put(
 *     path="/api/updateProfile",
 *     summary="Actualizar perfil de usuario",
 *     tags={"Autenticación"},
 *     security={{"bearerAuth":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name", "last_name", "phone_number", "email"},
 *             @OA\Property(property="name", type="string"),
 *             @OA\Property(property="last_name", type="string"),
 *             @OA\Property(property="phone_number", type="string"),
 *             @OA\Property(property="email", type="string", format="email"),
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Perfil actualizado exitosamente"
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Errores de validación"
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="No autorizado"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/forgotPassword",
 *     summary="Recuperar contraseña",
 *     tags={"Autenticación"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"email"},
 *             @OA\Property(property="email", type="string", format="email")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Se ha enviado un correo electrónico con la contraseña generada"
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Error de validación"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="El correo electrónico no está registrado"
 *     )
 * )
 *
 */
class Auth {}
