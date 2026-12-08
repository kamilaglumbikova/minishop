<?php

namespace App\Controller\Api;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/products', name: 'api_product_')]
final class ProductController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(ProductRepository $repository): JsonResponse
    {
        return $this->json($repository->findAll(), context: ['groups' => ['product:read']]);
    }

    #[Route('/{id}', name:'detail', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function detail(Product $product): JsonResponse
    {
        return $this->json($product, context: ['groups' => ['product:read']]);
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(#[MapRequestPayload] Product $product, EntityManagerInterface $em): JsonResponse
    {
        $em->persist($product);
        $em->flush();

        return $this->json($product, 201, context: ['groups' => ['product:read']]);
    }

    #[Route('/{id}', name: 'delete', requirements: ['id' => '\d+'], methods: ['DELETE'])]
    public function delete(Product $product, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($product);
        $em->flush();

        return $this->json(null, 204);
    }
}
