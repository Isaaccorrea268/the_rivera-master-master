<?php

namespace App\Docs;

/**
 * @OA\Tag(
 *     name="Servicios",
 *     description="Operaciones sobre servicios"
 * )
 */

/**
 * @OA\Get(
 *     path="/api/servicios",
 *     tags={"Servicios"},
 *     summary="Listado de servicios",
 *     @OA\Response(response=200, description="OK")
 * )
 */

/**
 * @OA\Post(
 *     path="/api/servicios",
 *     tags={"Servicios"},
 *     summary="Crear servicio",
 *     @OA\RequestBody(@OA\MediaType(mediaType="application/json")),
 *     @OA\Response(response=201, description="Created")
 * )
 */
class ServicioDocs {}
