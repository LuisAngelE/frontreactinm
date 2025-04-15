<?php

namespace App\Http\Controllers\Documentacion;

use OpenApi\Annotations as OA;

/**
 * @OA\Get(
 *     path="/api/verify-account",
 *     summary="Enviar código de verificación por correo electrónico",
 *     description="Envía un código de verificación al correo del usuario autenticado",
 *     tags={"Verificación de cuenta"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Código enviado exitosamente"
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="No autorizado"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/verify-account-check",
 *     summary="Verificar código de cuenta",
 *     description="Verifica si el código ingresado es válido para confirmar la cuenta del usuario",
 *     tags={"Verificación de cuenta"},
 *     security={{"bearerAuth":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"code"},
 *             @OA\Property(property="code", type="string", example="4567")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Código válido"
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Código inválido o expirado"
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="No autorizado"
 *     )
 * )
 */
class VerifyAccount {}
