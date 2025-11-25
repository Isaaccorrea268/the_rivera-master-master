<?php

namespace App\Docs;

/**
 * @OA\Tag(
 *     name="Clientes",
 *     description="Operaciones sobre clientes"
 * )
 */

/**
 * @OA\Get(
 *     path="/api/clientes",
 *     tags={"Clientes"},
 *     summary="Listado de clientes",
 *     @OA\Response(response=200, description="OK")
 * )
 */

/**
 * @OA\Post(
 *     path="/api/clientes",
 *     tags={"Clientes"},
 *     summary="Crear cliente",
 *     @OA\RequestBody(@OA\MediaType(mediaType="application/json")),
 *     @OA\Response(response=201, description="Created")
 * )
 */
class ClienteDocs {}
