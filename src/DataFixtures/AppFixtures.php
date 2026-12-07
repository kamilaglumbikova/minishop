<?php
// src/DataFixtures/AppFixtures.php
namespace App\DataFixtures;

use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $products = [
            ['Tričko', 'TSHIRT-01', 1299],
            ['Hrnek', 'MUG-01', 249],
            ['Mikina', 'HOODIE-01', 1890],
        ];

        foreach ($products as [$name, $sku, $price]) {
            $product = new Product();
            $product->setName($name);
            $product->setSku($sku);
            $product->setPrice($price);

            $manager->persist($product);
        }

        $manager->flush();
    }
}