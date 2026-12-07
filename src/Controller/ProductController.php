<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{
    private const PRODUCTS = [
        'TSHIRT-01' => ['name' => 'Tričko', 'price' => 1299, 'sku' => 'TSHIRT-01'],
        'MUG-01'    => ['name' => 'Hrnek',  'price' => 249,  'sku' => 'MUG-01'],
    ];

    #[Route('/products', name: 'product_list')]
    public function list(): Response
    {
        return $this->render('product/index.html.twig', [
            'products' => self::PRODUCTS,
        ]);
    }

    #[Route('/products/{sku}', name: 'product_show')]
    public function show(string $sku): Response
    {
        $product = self::PRODUCTS[$sku] ?? throw $this->createNotFoundException();

        return $this->render('product/detail.html.twig', [
            'product' => $product,
        ]);
    }
}
