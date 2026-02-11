<?php
namespace App\Controller;

use App\Repository\OrderRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1')]
class HeavyController extends AbstractController
{
    #[Route('/heavy/orders', methods: ['GET'])]
    public function list(OrderRepository $repo): JsonResponse
    {
        // Assume database is seeded with 50 complex orders
        $orders = $repo->findAll(); 
        
        return $this->json($orders, 200, [], ['groups' => 'order:read']);
    }
}
