<?php

namespace App\Http\Controllers\Documentacion;

use OpenApi\Annotations as OA;

/**
 * @OA\Get(
 *     path="/api/properties",
 *     summary="Filtrar y obtener propiedades activas",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="tipos",
 *         in="query",
 *         required=false,
 *         description="Tipos de servicio (array de nombres)",
 *         @OA\Schema(type="array", @OA\Items(type="string"))
 *     ),
 *     @OA\Parameter(
 *         name="categorias",
 *         in="query",
 *         required=false,
 *         description="Categorías de propiedad (array de nombres)",
 *         @OA\Schema(type="array", @OA\Items(type="string"))
 *     ),
 *     @OA\Parameter(
 *         name="state",
 *         in="query",
 *         required=false,
 *         description="ID del estado",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Parameter(
 *         name="municipality",
 *         in="query",
 *         required=false,
 *         description="ID del municipio",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Parameter(
 *         name="name",
 *         in="query",
 *         required=false,
 *         description="Nombre de la propiedad o calle",
 *         @OA\Schema(type="string")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Listado de propiedades filtradas",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/propertiesAdmin",
 *     summary="Obtener todas las propiedades activas para el administrador",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Lista de propiedades activas con información detallada",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/propertiesPerUser/{id}",
 *     summary="Obtener propiedades asociadas a un usuario específico",
 *     tags={"Propiedades"},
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
 *         description="Lista de propiedades activas asociadas al usuario",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
 *         )
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/property/images/{property_id}",
 *     summary="Subir una imagen para una propiedad específica",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="property_id",
 *         in="path",
 *         required=true,
 *         description="ID de la propiedad",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"file"},
 *             @OA\Property(property="file", type="string", format="binary")
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Imagen subida correctamente y propiedad actualizada",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="object"),
 *             @OA\Property(property="services", type="array", @OA\Items(type="object"))
 *         )
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Error de validación o archivo no válido",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string", example="La imagen no es válida")
 *         )
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Error interno del servidor",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string", example="Error al guardar la imagen")
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/pending/properties",
 *     summary="Obtener propiedades pendientes",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Lista de propiedades con estado 'PENDING' y detalles completos",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
 *         )
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Error al obtener las propiedades",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string", example="Error al cargar las propiedades pendientes")
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/pending/propertiesuser/{id}",
 *     summary="Obtener propiedades pendientes asociadas a un usuario específico",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del usuario para filtrar las propiedades asociadas",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Lista de propiedades con estado 'PENDING' asociadas al usuario especificado",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="array", @OA\Items(type="object"))
 *         )
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Error al obtener las propiedades",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string", example="Error al cargar las propiedades pendientes")
 *         )
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/properties/{propertyId}/publish",
 *     summary="Publicar una propiedad pendiente",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="propertyId",
 *         in="path",
 *         required=true,
 *         description="ID de la propiedad que se desea publicar",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Mensaje indicando que la propiedad ha sido publicada",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="La propiedad con ID 123 ha sido publicada.")
 *         )
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="No se encontró ninguna propiedad pendiente con el ID especificado",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="No se encontró ninguna propiedad pendiente con el ID 123.")
 *         )
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Error al intentar publicar la propiedad",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string", example="Error al intentar publicar la propiedad.")
 *         )
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/properties/{propertyId}/pending",
 *     summary="Cambiar el estado de una propiedad publicada a pendiente",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="propertyId",
 *         in="path",
 *         required=true,
 *         description="ID de la propiedad que se desea cambiar a pendiente",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Mensaje indicando que la propiedad ha sido cambiada a pendiente",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="La propiedad con ID 123 ha sido pendiente.")
 *         )
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="No se encontró ninguna propiedad publicada con el ID especificado",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="No se encontró ninguna propiedad publicada con el ID 123.")
 *         )
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Error al intentar cambiar el estado de la propiedad",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string", example="Error al intentar cambiar el estado de la propiedad.")
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/properties/{id}",
 *     summary="Mostrar detalles de una propiedad",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la propiedad",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Detalles de la propiedad",
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(property="data", type="object"),
 *             @OA\Property(property="services", type="array", @OA\Items(type="object"))
 *         )
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Propiedad no encontrada"
 *     ),
 *     @OA\Response(
 *         response=500,
 *         description="Error al obtener la propiedad"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/showAdmin/{id}",
 *     summary="Obtener una propiedad por ID (vista administrador)",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la propiedad",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Propiedad encontrada con datos relacionados",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="object"),
 *             @OA\Property(property="services", type="array", @OA\Items(type="object"))
 *         )
 *     )
 * )
 *
 * @OA\Delete(
 *     path="/api/properties/{id}",
 *     summary="Eliminar una propiedad",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la propiedad a eliminar",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Propiedad eliminada correctamente",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="La propiedad se ha eliminado exitosamente")
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/countProperty",
 *     summary="Contar todas las propiedades",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Total de propiedades",
 *         @OA\JsonContent(
 *             @OA\Property(property="count", type="integer", example=150)
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/countRent",
 *     summary="Contar propiedades en renta",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Total de propiedades en renta",
 *         @OA\JsonContent(
 *             @OA\Property(property="propertiesForRent", type="integer", example=45)
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/countVent",
 *     summary="Contar propiedades en venta",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Total de propiedades en venta",
 *         @OA\JsonContent(
 *             @OA\Property(property="propertiesForSale", type="integer", example=70)
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/generatePDF/{id}",
 *     summary="Generar PDF de una propiedad",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la propiedad",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="PDF generado correctamente (archivo descargable)",
 *         @OA\MediaType(
 *             mediaType="application/pdf"
 *         )
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Propiedad no encontrada",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string", example="Propiedad no encontrada")
 *         )
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/sold/{id}",
 *     summary="Marcar propiedad como vendida",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la propiedad publicada",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Propiedad marcada como vendida",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="La propiedad con ID 123 ha sido marcada como vendida.")
 *         )
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Propiedad no encontrada o no publicada",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="No se encontró ninguna propiedad publicada con el ID 123.")
 *         )
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/SoldToPublished/{id}",
 *     summary="Cambiar estado de 'vendida' a 'publicada'",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la propiedad vendida",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Propiedad marcada como publicada",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="La propiedad con ID 123 ha sido marcada como publicada.")
 *         )
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Propiedad no encontrada o no vendida",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="No se encontró ninguna propiedad vendida con el ID 123.")
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/getSOLD",
 *     summary="Obtener todas las propiedades vendidas",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Lista de propiedades vendidas",
 *         @OA\JsonContent(
 *             @OA\Property(property="data", type="array", @OA\Items(
 *                 @OA\Property(property="id", type="integer"),
 *                 @OA\Property(property="title", type="string"),
 *                 @OA\Property(property="status", type="string", example="vendida"),
 *                 @OA\Property(property="images", type="array", @OA\Items(type="string", format="url"))
 *             ))
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/getSOLDTypeUser/{id}",
 *     summary="Obtener propiedades vendidas asociadas a un usuario",
 *     tags={"Propiedades"},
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
 *         description="Lista de propiedades vendidas asociadas al usuario"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/rented/{id}",
 *     summary="Marcar propiedad como rentada",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la propiedad",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Propiedad marcada como rentada"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Propiedad no encontrada o no publicada"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/api/RentedToPublished/{id}",
 *     summary="Cambiar propiedad de rentada a publicada",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID de la propiedad",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Propiedad marcada como publicada"
 *     ),
 *     @OA\Response(
 *         response=404,
 *         description="Propiedad no encontrada o no rentada"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/getRENTED",
 *     summary="Obtener propiedades rentadas",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Lista de propiedades rentadas"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/api/getRENTEDTypeUser/{id}",
 *     summary="Obtener propiedades rentadas por usuario o asesor",
 *     tags={"Propiedades"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="ID del usuario o asesor",
 *         @OA\Schema(type="integer")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Lista de propiedades rentadas asociadas al usuario"
 *     )
 * )
 */



class Property {}
