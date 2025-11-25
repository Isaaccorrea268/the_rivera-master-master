<?php
require __DIR__ . '/../vendor/autoload.php';

try {
    $openapi = \OpenApi\scan([__DIR__ . '/../app']);
    echo "OK\n";
    // Print number of paths found
    $paths = $openapi->paths ?? [];
    echo "Paths count: " . count((array)$paths) . "\n";
} catch (Throwable $e) {
    echo "ERR: " . get_class($e) . " - " . $e->getMessage() . "\n";
}
