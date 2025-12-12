<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ValuationControllerTest extends WebTestCase
{
    public function testEstimateEndpointReturnsRange(): void
    {
        $client = static::createClient();

        // We can mock the Clock service in the container if needed
        // For simplicity here, we assume standard container mocking behavior:
        // $client->getContainer()->set(ClockInterface::class, $mockClock);

        $client->request(
            'POST',
            '/api/v1/valuation/estimate',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'brand' => 'Zara',
                'category' => 'dresses',
                'condition' => 'new',
            ])
        );

        $this->assertResponseIsSuccessful();
        $response = json_decode($client->getResponse()->getContent(), true);

        $this->assertEquals('success', $response['status']);
        $this->assertArrayHasKey('estimated_price_min', $response['data']);
        $this->assertArrayHasKey('estimated_price_max', $response['data']);
    }
}
