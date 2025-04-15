<?php

namespace App\Http\Controllers\Documentacion;

use OpenApi\Annotations as OA;

/**
 * @OA\Post(
 *     path="/api/AditionalService",
 *     summary="Crear propiedad adicional",
 *     tags={"Propiedades Adicionales"},
 *     security={{"bearerAuth":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name", "property_id"},
 *             @OA\Property(property="name", type="string", example="Jardín"),
 *             @OA\Property(property="property_id", type="integer", example=10)
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Propiedad adicional creada exitosamente"
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Propiedad principal no encontrada"
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Validación fallida"
 *     )
 * )
 *
 * @OA\Put(
 *     path="/api/updateService/{id}",
 *     summary="Actualizar propiedad adicional",
 *     description="Actualiza una propiedad adicional existente",
 *     tags={"Propiedades Adicionales"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la propiedad adicional",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name", "property_id"},
 *             @OA\Property(property="name", type="string", example="Terraza"),
 *             @OA\Property(property="property_id", type="integer", example=10)
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Propiedad adicional actualizada exitosamente"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Propiedad o registro adicional no encontrado"
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Validación fallida"
 *     )
 * )
 *
 * @OA\Delete(
 *     path="/api/deleteService/{id}",
 *     summary="Eliminar propiedad adicional",
 *     description="Elimina una propiedad adicional por ID",
 *     tags={"Propiedades Adicionales"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del registro adicional",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Registro eliminado exitosamente"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Registro no encontrado"
 *     )
 * )
 */
class AditionalProperties {}
