<?php

namespace App\Docs;

/**
 * @OA\Tag(
 *     name="Citas",
 *     description="Operaciones sobre citas"
 * )
 */

/**
 * @OA\Get(
 *     path="/api/citas",
 *     tags={"Citas"},
 *     summary="Listado de citas",
 *     @OA\Response(response=200, description="OK")
 * )
 */

/**
 * @OA\Get(
 *     path="/api/citas/{id}",
 *     tags={"Citas"},
 *     summary="Mostrar una cita",
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\Response(response=200, description="OK"),
 *     @OA\Response(response=404, description="Not Found")
 * )
 */

/**
 * @OA\Post(
 *     path="/api/citas",
 *     tags={"Citas"},
 *     summary="Crear una cita",
 *     @OA\RequestBody(@OA\MediaType(mediaType="application/json")),
 *     @OA\Response(response=201, description="Created")
 * )
 */

/**
 * @OA\Put(
 *     path="/api/citas/{id}",
 *     tags={"Citas"},
 *     summary="Actualizar una cita",
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\RequestBody(@OA\MediaType(mediaType="application/json")),
 *     @OA\Response(response=202, description="Accepted")
 * )
 */

/**
 * @OA\Delete(
 *     path="/api/citas/{id}",
 *     tags={"Citas"},
 *     summary="Eliminar una cita",
 *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
 *     @OA\Response(response=204, description="No Content")
 * )
 */
class CitaDocs {}
