<?php

namespace App\Http\Controllers\Documentacion;

use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Estados",
 *     description="Operaciones relacionadas con los estados y municipios"
 * )
 *
 * @OA\Get(
 *     path="/api/states",
 *     summary="Obtener lista de estados",
 *     tags={"Estados"},
 *     @OA\Response(
 *         response=200,
 *         description="Lista de estados obtenida exitosamente",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="data", type="array", @OA\Items(
 *                 type="object",
 *                 @OA\Property(property="id", type="integer", example=1),
 *                 @OA\Property(property="name", type="string", example="Jalisco")
 *             ))
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/states/municipalities/{state_id}",
 *     summary="Obtener municipios de un estado",
 *     tags={"Estados"},
 *     @OA\Parameter(
 *         name="state_id",
 *         in="path",
 *         required=true,
 *         description="ID del estado",
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Lista de municipios obtenida exitosamente",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="data", type="array", @OA\Items(
 *                 type="object",
 *                 @OA\Property(property="id", type="integer", example=101),
 *                 @OA\Property(property="name", type="string", example="Guadalajara"),
 *                 @OA\Property(property="state_id", type="integer", example=1)
 *             ))
 *         )
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Estado no encontrado"
 *     )
 * )
 */
class State {}
