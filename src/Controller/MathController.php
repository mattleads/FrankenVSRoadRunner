<?php
namespace App\Controller;

use App\Service\MathService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1')]
class MathController extends AbstractController
{
    #[Route('/math/matrix/{size}', requirements: ['size' => '\d+'], methods: ['GET'])]
    public function matrix(int $size, MathService $service): JsonResponse
    {
        // $size = 100 creates 1,000,000 iterations.
        $start = microtime(true);
        $service->multiplyMatrix($size);
        $duration = microtime(true) - $start;

        return $this->json([
            'size' => $size,
            'duration_ms' => $duration * 1000,
            'memory_peak' => memory_get_peak_usage(true)
        ]);
    }
}
