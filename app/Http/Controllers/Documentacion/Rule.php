<?php

namespace App\Http\Controllers\Documentacion;

use OpenApi\Annotations as OA;

/**
 * @OA\Get(
 *     path="/api/sale/rules",
 *     summary="Obtener lista de servicios",
 *     description="Devuelve una lista de todos los servicios con sus IDs y nombres.",
 *     tags={"Servicios"},
 *     @OA\Response(
 *         response=200,
 *         description="Lista de servicios",
 *         @OA\JsonContent(
 *             @OA\Property(
 *                 property="data",
 *                 type="array",
 *                 @OA\Items(
 *                     @OA\Property(property="id", type="integer", example=1),
 *                     @OA\Property(property="name", type="string", example="Limpieza")
 *                 )
 *             )
 *         )
 *     )
 * )
 */

class Rule {}
