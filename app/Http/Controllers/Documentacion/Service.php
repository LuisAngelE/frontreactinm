<?php

namespace App\Http\Controllers\Documentacion;

use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Servicios",
 *     description="Operaciones relacionadas con los servicios"
 * )
 *
 * @OA\Get(
 *     path="/api/services",
 *     summary="Obtener todos los servicios",
 *     tags={"Servicios"},
 *     @OA\Response(
 *         response=200,
 *         description="Lista de servicios",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="array", @OA\Items(
 *                 @OA\Property(property="id", type="integer"),
 *                 @OA\Property(property="name", type="string")
 *             ))
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/services/{id}",
 *     summary="Obtener un servicio por ID",
 *     tags={"Servicios"},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del servicio",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Servicio encontrado",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="object",
 *                 @OA\Property(property="id", type="integer"),
 *                 @OA\Property(property="name", type="string")
 *             )
 *         )
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/services",
 *     summary="Crear un nuevo servicio",
 *     tags={"Servicios"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name"},
 *             @OA\Property(property="name", type="string", example="Limpieza")
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Servicio creado exitosamente",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="object",
 *                 @OA\Property(property="id", type="integer"),
 *                 @OA\Property(property="name", type="string")
 *             )
 *         )
 *     )
 * )
 *
 * @OA\Put(
 *     path="/api/services/{id}",
 *     summary="Actualizar un servicio existente",
 *     tags={"Servicios"},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del servicio a actualizar",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name"},
 *             @OA\Property(property="name", type="string", example="Reparación")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Servicio actualizado correctamente",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="object",
 *                 @OA\Property(property="id", type="integer"),
 *                 @OA\Property(property="name", type="string")
 *             ),
 *             @OA\Property(property="message", type="string", example="Servicio actualizado correctamente")
 *         )
 *     )
 * )
 *
 * @OA\Delete(
 *     path="/api/services/{id}",
 *     summary="Eliminar un servicio",
 *     tags={"Servicios"},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del servicio a eliminar",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Servicio eliminado correctamente",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Servicio eliminado correctamente")
 *         )
 *     ),
 *     @OA\Response(
 *         response=409,
 *         description="Conflicto: el servicio está relacionado con propiedades",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string", example="Este servicio no puede eliminarse porque está vinculado a propiedades.")
 *         )
 *     )
 * )
 */
class Service {}
