<?php

namespace App\Http\Controllers\Documentacion;

use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Reservas",
 *     description="Operaciones relacionadas con las reservas de propiedades"
 * )
 *
 * @OA\Get(
 *     path="/api/visitPending",
 *     summary="Obtener reservas pendientes con relaciones de propiedad",
 *     tags={"Reservas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Listado de reservas pendientes",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/visitTypeUserPending/{id}",
 *     summary="Obtener reservas pendientes por usuario (propietario o administrador)",
 *     tags={"Reservas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del usuario (propietario o administrador)",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Listado de reservas pendientes por usuario",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/indexClient",
 *     summary="Obtener todas las reservas de clientes con relaciones de propiedad",
 *     tags={"Reservas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Listado de reservas de clientes",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/indexTypeUserClient/{id}",
 *     summary="Obtener reservas de un cliente específico con relaciones de propiedad",
 *     tags={"Reservas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del cliente",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Listado de reservas del cliente",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/showVisit/{id}",
 *     summary="Mostrar detalles de una reserva específica y su propiedad asociada",
 *     tags={"Reservas"},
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
 *         description="Datos de la reserva y la propiedad asociada",
 *         @OA\JsonContent(
 *             @OA\Property(property="bookingData", type="object"),
 *             @OA\Property(property="propertyData", type="object")
 *         )
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Reserva o propiedad no encontrada",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string", example="Booking not found")
 *         )
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/bookMovil",
 *     summary="Crear una nueva reserva de visita",
 *     tags={"Reservas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name","phone","email","last_name","message","property_id"},
 *             @OA\Property(property="name", type="string", example="Juan"),
 *             @OA\Property(property="last_name", type="string", example="Pérez"),
 *             @OA\Property(property="phone", type="string", example="5551234567"),
 *             @OA\Property(property="email", type="string", example="juan@example.com"),
 *             @OA\Property(property="message", type="string", example="Estoy interesado en visitar la propiedad."),
 *             @OA\Property(property="property_id", type="integer", example=184),
 *             @OA\Property(property="user_id", type="integer", example=12)
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Reserva creada correctamente",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=true),
 *             @OA\Property(property="message", type="string", example="Solicitud subida correctamente"),
 *             @OA\Property(property="data", type="object")
 *         )
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Datos inválidos",
 *         @OA\JsonContent(
 *             @OA\Property(property="errors", type="array", @OA\Items(type="string"))
 *         )
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Error interno al crear la reserva",
 *         @OA\JsonContent(
 *             @OA\Property(property="success", type="boolean", example=false),
 *             @OA\Property(property="message", type="string", example="Error al subir la solicitud"),
 *             @OA\Property(property="error", type="string")
 *         )
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/bookEdit/{id}",
 *     summary="Actualizar una reserva de visita",
 *     tags={"Reservas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id", in="path", required=true, description="ID de la reserva", @OA\Schema(type="integer")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             @OA\Property(property="name", type="string", example="Luis"),
 *             @OA\Property(property="last_name", type="string", example="Espinoza"),
 *             @OA\Property(property="phone", type="string", example="5512345678"),
 *             @OA\Property(property="email", type="string", example="luis@mail.com"),
 *             @OA\Property(property="message", type="string", example="Quisiera agendar una visita."),
 *             @OA\Property(property="property_id", type="integer", example=184),
 *             @OA\Property(property="user_id", type="integer", example=12),
 *             @OA\Property(property="status", type="integer", example=1)
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Reserva actualizada con éxito"
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Error de validación"
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Error del servidor"
 *     )
 * )
 *
 * @OA\Delete(
 *     path="/api/visitDestroy/{id}",
 *     summary="Eliminar una reserva de visita",
 *     tags={"Reservas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id", in="path", required=true, description="ID de la reserva a eliminar", @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Reserva eliminada con éxito"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Reserva no encontrada"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/booking/approve/{id}",
 *     summary="Aprobar una visita pendiente",
 *     tags={"Reservas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id", in="path", required=true, description="ID de la reserva a aprobar", @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Visita aprobada exitosamente"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Visita pendiente no encontrada"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/booking/revert/{id}",
 *     summary="Revertir una visita aprobada a pendiente",
 *     tags={"Reservas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id", in="path", required=true, description="ID de la reserva a revertir", @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Visita revertida a pendiente"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Visita aprobada no encontrada"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/booking/Attended/{id}",
 *     summary="Marcar visita como asistida",
 *     tags={"Reservas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id", in="path", required=true, description="ID de la reserva aprobada", @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Visita marcada como asistida"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Visita aprobada no encontrada"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/booking/Assistance/{id}",
 *     summary="Marcar visita como sin asistencia",
 *     tags={"Reservas"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id", in="path", required=true, description="ID de la reserva aprobada", @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Visita marcada como sin asistencia"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Visita aprobada no encontrada"
 *     )
 * )
 */
class Booking {}
