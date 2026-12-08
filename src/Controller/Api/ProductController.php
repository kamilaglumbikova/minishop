<?php

namespace App\Controller\Api;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{
    #[Route('/api/products', name: 'api_product_list', methods: ['GET'])]
    public function list(ProductRepository $repository): JsonResponse
    {
        return $this->json($repository->findAll(), context: ['groups' => 'product:read']);
    }

    #[Route('/api/products/{id}', name:'api_product_detail', methods: ['GET'])]
    public function detail(Product $product): JsonResponse
    {
        return $this->json($product, context: ['groups' => 'product:read']);
    }
}
