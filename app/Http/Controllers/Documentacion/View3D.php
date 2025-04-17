<?php

namespace App\Http\Controllers\Documentacion;

use OpenApi\Annotations as OA;

/**
 * @OA\Post(
 *     path="/api/View3D",
 *     summary="Crear vista 3D para una propiedad",
 *     tags={"Vista 3D"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"link", "property_id"},
 *             @OA\Property(property="link", type="string", example="https://example.com/view3d"),
 *             @OA\Property(property="property_id", type="integer", example=184)
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Vista 3D creada correctamente"
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="La propiedad no fue encontrada"
 *     )
 * )
 *
 * @OA\Delete(
 *     path="/api/View3D/{id}",
 *     summary="Eliminar vista 3D por ID",
 *     tags={"Vista 3D"},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la vista 3D a eliminar",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Vista 3D eliminada correctamente"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Vista 3D no encontrada"
 *     )
 * )
 */


class View3D {}
