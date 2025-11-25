<?php

namespace App\Docs;

/**
 * @OA\Info(
 *     title="The Rivera API",
 *     version="1.0.0",
 *     description="Documentación mínima para pruebas"
 * )
 */

/**
 * @OA\Get(
 *     path="/api/citas",
 *     tags={"Citas"},
 *     summary="Listado de citas",
 *     @OA\Response(response=200, description="Listado retornado correctamente")
 * )
 */
class SwaggerAnnotations
{
    // Archivo solo para anotaciones OpenAPI (swagger-php)
}
