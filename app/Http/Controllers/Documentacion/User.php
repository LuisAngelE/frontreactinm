<?php

namespace App\Http\Controllers\Documentacion;

use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Usuarios",
 *     description="Operaciones relacionadas con los usuarios"
 * )
 *
 * @OA\Get(
 *     path="/api/users",
 *     summary="Obtener todos los usuarios con su imagen e información relacionada",
 *     tags={"Usuarios"},
 *     @OA\Response(
 *         response=200,
 *         description="Lista de usuarios",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="array", @OA\Items(
 *                 @OA\Property(property="id", type="integer"),
 *                 @OA\Property(property="name", type="string"),
 *                 @OA\Property(property="email", type="string"),
 *                 @OA\Property(property="type_user", type="integer"),
 *                 @OA\Property(property="image", type="string", format="url")
 *             ))
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/users/type/{type}",
 *     summary="Obtener usuarios por tipo",
 *     tags={"Usuarios"},
 *     @OA\Parameter(
 *         name="type",
 *         in="path",
 *         required=true,
 *         description="Tipo de usuario",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Lista de usuarios filtrada por tipo",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="array", @OA\Items(
 *                 @OA\Property(property="id", type="integer"),
 *                 @OA\Property(property="name", type="string"),
 *                 @OA\Property(property="email", type="string"),
 *                 @OA\Property(property="type_user", type="integer"),
 *                 @OA\Property(property="image", type="string", format="url")
 *             ))
 *         )
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/users",
 *     summary="Crear un nuevo usuario",
 *     tags={"Usuarios"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name", "email", "password"},
 *             @OA\Property(property="name", type="string", example="Juan Pérez"),
 *             @OA\Property(property="email", type="string", format="email", example="juan@example.com"),
 *             @OA\Property(property="password", type="string", example="12345678")
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Usuario creado exitosamente",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="object",
 *                 @OA\Property(property="id", type="integer"),
 *                 @OA\Property(property="name", type="string"),
 *                 @OA\Property(property="email", type="string")
 *             )
 *         )
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Datos inválidos o faltantes"
 *     )
 * )
 *
 * @OA\Delete(
 *     path="/api/users/{id}",
 *     summary="Eliminar un usuario (solo si no tiene propiedades asociadas)",
 *     tags={"Usuarios"},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del usuario a eliminar",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Usuario eliminado exitosamente",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="El usuario y sus relaciones se han eliminado exitosamente")
 *         )
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="El usuario tiene propiedades asociadas y no puede eliminarse",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string", example="No se puede eliminar el usuario porque tiene propiedades asociadas.")
 *         )
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="El usuario no existe",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="El usuario no existe")
 *         )
 *     )
 * )
 *
 * @OA\Put(
 *     path="/api/updateTypeUser/{id}",
 *     summary="Actualizar información de un usuario",
 *     tags={"Usuarios"},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del usuario a actualizar",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name", "last_name", "type_user", "phone_number", "email", "password", "password_confirmation"},
 *             @OA\Property(property="name", type="string", example="Juan"),
 *             @OA\Property(property="last_name", type="string", example="Pérez"),
 *             @OA\Property(property="type_user", type="integer", example=3),
 *             @OA\Property(property="phone_number", type="string", example="5512345678"),
 *             @OA\Property(property="email", type="string", format="email", example="juan@example.com"),
 *             @OA\Property(property="password", type="string", example="password123"),
 *             @OA\Property(property="password_confirmation", type="string", example="password123")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Usuario actualizado correctamente",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="El usuario se ha modificado exitosamente"),
 *             @OA\Property(property="data", type="object",
 *                 @OA\Property(property="id", type="integer"),
 *                 @OA\Property(property="name", type="string"),
 *                 @OA\Property(property="email", type="string")
 *             )
 *         )
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Errores de validación"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Usuario no encontrado"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/users/{id}",
 *     summary="Obtener información de un usuario",
 *     tags={"Usuarios"},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del usuario",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Datos del usuario",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="object",
 *                 @OA\Property(property="id", type="integer", example=1),
 *                 @OA\Property(property="name", type="string", example="Juan"),
 *                 @OA\Property(property="email", type="string", example="juan@example.com")
 *             )
 *         )
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Usuario no encontrado"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/countUser",
 *     summary="Obtener el número total de usuarios",
 *     tags={"Usuarios"},
 *     @OA\Response(
 *         response=200,
 *         description="Número total de usuarios",
 *         @OA\JsonContent(
 *             @OA\Property(property="count", type="integer", example=150)
 *         )
 *     )
 * )
 */
class User {}
