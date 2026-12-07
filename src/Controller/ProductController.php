<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{

    #[Route('/products', name: 'product_list')]
    public function list(ProductRepository $repository): Response
    {
        return $this->render('product/index.html.twig', [
            'products' => $repository->findAll(),
        ]);
    }

    #[Route('/products/{sku}', name: 'product_show')]
    public function show(string $sku, ProductRepository $repository): Response
    {
        $product = $repository->findOneBy(['sku' => $sku])
            ?? throw $this->createNotFoundException();

        return $this->render('product/detail.html.twig', [
            'product' => $product,
        ]);
    }
}
