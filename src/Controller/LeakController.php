<?php
namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class LeakController
{
    // Intentional static leak
    private static array $buffer = [];

    #[Route('/api/v1/leak', methods: ['GET'])]
    public function leak(): JsonResponse
    {
        // Leak 1MB per request
        self::$buffer[] = str_repeat('A', 1024 * 1024);
        
        return new JsonResponse(['memory' => memory_get_usage(true)]);
    }
}
