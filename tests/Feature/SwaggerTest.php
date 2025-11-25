<?php

use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpFoundation\Response;

uses(RefreshDatabase::class);
uses(WithFaker::class);

test('swagger json endpoint returns valid openapi json', function () {
    // Ensure static file exists
    $response = $this->get('/docs?api-docs.json');

    $response->assertStatus(Response::HTTP_OK);
    $response->assertHeader('Content-Type');

    $content = $response->getContent();
    $data = json_decode($content, true);

    // Basic validation
    expect($data)->toBeArray();
    expect($data['openapi'] ?? null)->toBe('3.0.0');
    expect(isset($data['paths']))->toBeTrue();
});

test('swagger ui page loads', function () {
    $response = $this->get('/api/documentation');

    $response->assertStatus(Response::HTTP_OK);
    $response->assertSee('swagger-ui');
});
