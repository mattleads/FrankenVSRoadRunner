<?php
namespace App\Controller;

use App\DTO\ProductDto;
use App\Entity\Product;
use App\Service\RequestCounterService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1')]
class BenchmarkController extends AbstractController
{
    public function __construct(private readonly RequestCounterService $counter)
    {
    }

    #[Route('/products', methods: ['POST'])]
    public function create(
        #[MapRequestPayload] ProductDto $dto,
        EntityManagerInterface $em
    ): JsonResponse
    {
        // Simple logic to test throughput
        $product = new Product($dto->name, $dto->price);
        $em->persist($product);
        $em->flush();

        return $this->json($product, 201, [], ['groups' => 'product:read']);
    }

    #[Route('/ping', methods: ['GET'])]
    public function ping(): JsonResponse
    {
        $this->counter->increment(); // Increment on each call

        return new JsonResponse([
            'status' => 'pong',
            'timestamp' => time(),
            'request_count_for_this_worker' => $this->counter
        ]);
    }
}
