<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ProductControllerTest extends WebTestCase
{
    public function testListShowsProducts(): void
    {
        $client = static::createClient();
        $client->request('GET', '/products');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Produkty');
    }

    public function testUnknownProductReturns404(): void
    {
        $client = static::createClient();
        $client->request('GET', '/products/NEEXISTUJE');

        $this->assertResponseStatusCodeSame(404);
    }

    public function testDetailShowsProduct(): void
    {
        $client = static::createClient();
        $client->request('GET', '/products/MUG-01');

        $this->assertResponseIsSuccessful();
    }
}