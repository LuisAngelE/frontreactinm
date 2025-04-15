<?php

namespace App\Http\Controllers\Documentacion;

use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Categorías",
 *     description="Operaciones relacionadas con categorías"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Introduce el token de acceso aquí"
 * )
 *
 * @OA\Get(
 *     path="/api/categories",
 *     tags={"Categorías"},
 *     summary="Listar todas las categorías",
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Lista de categorías"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/categories/{id}",
 *     tags={"Categorías"},
 *     summary="Mostrar una categoría específica",
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la categoría",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Datos de la categoría"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/categories",
 *     tags={"Categorías"},
 *     summary="Crear una nueva categoría",
 *     security={{"bearerAuth":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name"},
 *             @OA\Property(property="name", type="string", example="Casas")
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Categoría creada exitosamente"
 *     )
 * )
 *
 * @OA\Put(
 *     path="/api/categories/{id}",
 *     tags={"Categorías"},
 *     summary="Actualizar una categoría",
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la categoría a actualizar",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name"},
 *             @OA\Property(property="name", type="string", example="Departamentos")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Categoría actualizada correctamente"
 *     )
 * )
 *
 * @OA\Delete(
 *     path="/api/categories/{id}",
 *     tags={"Categorías"},
 *     summary="Eliminar una categoría",
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la categoría a eliminar",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Categoría eliminada correctamente"
 *     ),
 *     @OA\Response(
 *         response=409,
 *         description="La categoría está enlazada a propiedades"
 *     )
 * )
 */
class Category {}
