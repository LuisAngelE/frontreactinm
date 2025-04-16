<?php

namespace App\Http\Controllers\Documentacion;

use OpenApi\Annotations as OA;

/**
 * @OA\Get(
 *     path="/api/reportBooking",
 *     summary="Listar todas las reservas con sus reportes",
 *     tags={"Reportes de Reservas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Lista de reservas con reportes asociados"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/reportBooking",
 *     summary="Crear una nueva solicitud de reporte de visita",
 *     tags={"Reportes de Reservas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"location", "spaces", "conservation", "distribution", "functionality", "price", "purchase_rent", "because", "service", "report_id"},
 *             @OA\Property(property="location", type="integer", example=1),
 *             @OA\Property(property="spaces", type="integer", example=1),
 *             @OA\Property(property="conservation", type="integer", example=1),
 *             @OA\Property(property="distribution", type="integer", example=1),
 *             @OA\Property(property="functionality", type="integer", example=1),
 *             @OA\Property(property="price", type="integer", example=1),
 *             @OA\Property(property="purchase_rent", type="integer", example=1),
 *             @OA\Property(property="because", type="string"),
 *             @OA\Property(property="service", type="integer", example=1),
 *             @OA\Property(property="comments", type="string"),
 *             @OA\Property(property="observations", type="string"),
 *             @OA\Property(property="report_id", type="integer", example=151)
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Solicitud creada correctamente"
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Error al crear la solicitud"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/reportBooking/{id}",
 *     summary="Mostrar una reserva específica con su reporte",
 *     tags={"Reportes de Reservas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la reserva",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Reserva encontrada con su reporte"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Reserva no encontrada"
 *     )
 * )
 *
 * @OA\Put(
 *     path="/api/reportBooking/{id}",
 *     summary="Actualizar una solicitud de reporte de visita",
 *     tags={"Reportes de Reservas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la solicitud a actualizar",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"location", "spaces", "conservation", "distribution", "functionality", "price", "purchase_rent", "because", "service", "report_id"},
 *             @OA\Property(property="location", type="integer", example=1),
 *             @OA\Property(property="spaces", type="integer", example=1),
 *             @OA\Property(property="conservation", type="integer", example=1),
 *             @OA\Property(property="distribution", type="integer", example=1),
 *             @OA\Property(property="functionality", type="integer", example=1),
 *             @OA\Property(property="price", type="integer", example=1),
 *             @OA\Property(property="purchase_rent", type="integer", example=1),
 *             @OA\Property(property="because", type="string"),
 *             @OA\Property(property="service", type="integer", example=1),
 *             @OA\Property(property="comments", type="string"),
 *             @OA\Property(property="observations", type="string"),
 *             @OA\Property(property="report_id", type="integer", example=151)
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Solicitud actualizada correctamente"
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Error al actualizar la solicitud"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/PDFReport/{id}",
 *     summary="Genera un PDF con la información de una reserva y su propiedad",
 *     tags={"Reportes de Reservas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la reserva",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="PDF generado correctamente",
 *         @OA\MediaType(
 *             mediaType="application/pdf"
 *         )
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Reserva o propiedad no encontrada"
 *     )
 * )
 */

class ReportBooking {}
