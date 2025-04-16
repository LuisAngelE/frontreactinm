<?php

namespace App\Http\Controllers\Documentacion;

use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Consultas",
 *     description="Operaciones relacionadas con las consultas de los usuarios"
 * )
 *
 * @OA\Get(
 *     path="/api/consultation",
 *     summary="Lista todas las consultas con usuario e imagen",
 *     tags={"Consultas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Consultas obtenidas correctamente",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(property="data", type="array", @OA\Items(
 *                 @OA\Property(property="id", type="integer"),
 *                 @OA\Property(property="message", type="string"),
 *                 @OA\Property(property="user", type="object",
 *                     @OA\Property(property="id", type="integer"),
 *                     @OA\Property(property="name", type="string"),
 *                     @OA\Property(property="image", type="string", format="url")
 *                 )
 *             ))
 *         )
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/consultation",
 *     summary="Crear una nueva consulta",
 *     tags={"Consultas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name", "last_name", "email", "phone", "message", "user_id"},
 *             @OA\Property(property="name", type="string"),
 *             @OA\Property(property="last_name", type="string"),
 *             @OA\Property(property="email", type="string", example="juan@example.com"),
 *             @OA\Property(property="phone", type="string", example="5551234567"),
 *             @OA\Property(property="message", type="string"),
 *             @OA\Property(property="user_id", type="integer", example=12)
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Consulta creada exitosamente",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(property="message", type="string", example="Solicitud subida correctamente"),
 *             @OA\Property(property="data", type="object")
 *         )
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Errores de validación",
 *         @OA\JsonContent(
 *             @OA\Property(property="errors", type="array", @OA\Items(type="string"))
 *         )
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Error del servidor",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string")
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/consultation/{id}",
 *     summary="Obtener detalles de una consulta por ID",
 *     tags={"Consultas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la consulta",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Consulta obtenida correctamente",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(property="data", type="object")
 *         )
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Consulta no encontrada",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string")
 *         )
 *     )
 * )
 *
 * @OA\Put(
 *     path="/api/consultation/{id}",
 *     summary="Actualizar una consulta existente",
 *     tags={"Consultas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la consulta a actualizar",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             @OA\Property(property="name", type="string"),
 *             @OA\Property(property="last_name", type="string"),
 *             @OA\Property(property="phone", type="string", example="5512345678"),
 *             @OA\Property(property="email", type="string", example="luis@mail.com"),
 *             @OA\Property(property="message", type="string"),
 *             @OA\Property(property="user_id", type="integer", example=12),
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Consulta actualizada correctamente",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(property="message", type="string", example="Consulta actualizada correctamente"),
 *             @OA\Property(property="data", type="object")
 *         )
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Errores de validación",
 *         @OA\JsonContent(
 *             @OA\Property(property="errors", type="array", @OA\Items(type="string"))
 *         )
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Error del servidor",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string")
 *         )
 *     )
 * )
 *
 * @OA\Delete(
 *     path="/api/consultation/{id}",
 *     summary="Eliminar una consulta",
 *     tags={"Consultas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la consulta a eliminar",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Consulta eliminada correctamente",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(property="message", type="string", example="Consulta eliminada correctamente")
 *         )
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Error del servidor",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string")
 *         )
 *     )
 * )
 *
 * @OA\get(
 *     path="/api/TypeUser/{id}",
 *     summary="Actualizar tipo de usuario a 3",
 *     tags={"Usuarios"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del usuario",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Tipo de usuario actualizado correctamente",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(property="data", type="object")
 *         )
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Usuario no encontrado",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=false),
 *             @OA\Property(property="message", type="string", example="Usuario no encontrado"),
 *             @OA\Property(property="error", type="string")
 *         )
 *     )
 * )
 */
class consultation {}
