<?php

namespace App\Tests\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ProductControllerTest extends WebTestCase
{
    public function testListReturnsJson(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/products');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('Content-Type', 'application/json');
    }

    public function testCreateReturns201(): void
    {
        $client = static::createClient();
        $client->jsonRequest('POST', '/api/products', [
            'name' => 'Testovací produkt',
            'sku' => 'TEST-'.uniqid(),
            'price' => 100,
        ]);

        $this->assertResponseStatusCodeSame(201);
    }

    public function testCreateWithEmptyNameReturns422(): void
    {
        $client = static::createClient();
        $client->jsonRequest('POST', '/api/products', [
            'name' => '',
            'sku' => 'TEST-'.uniqid(),
            'price' => 100,
        ]);

        $this->assertResponseStatusCodeSame(422);
    }
}