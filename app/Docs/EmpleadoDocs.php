<?php

namespace App\Docs;

/**
 * @OA\Tag(
 *     name="Empleados",
 *     description="Operaciones sobre empleados"
 * )
 */

/**
 * @OA\Get(
 *     path="/api/empleados",
 *     tags={"Empleados"},
 *     summary="Listado de empleados",
 *     @OA\Response(response=200, description="OK")
 * )
 */

/**
 * @OA\Post(
 *     path="/api/empleados",
 *     tags={"Empleados"},
 *     summary="Crear empleado",
 *     @OA\RequestBody(@OA\MediaType(mediaType="application/json")),
 *     @OA\Response(response=201, description="Created")
 * )
 */
class EmpleadoDocs {}
