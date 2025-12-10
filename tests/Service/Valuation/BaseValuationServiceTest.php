<?php

namespace App\Tests\Service\Valuation;

use App\Dto\Condition;
use App\Dto\ValuationRequest;
use App\Service\Valuation\BaseValuationService;
use PHPUnit\Framework\TestCase;

class BaseValuationServiceTest extends TestCase
{
    public function testEstimateReturnsBasePriceForKnownCategory(): void
    {
        $service = new BaseValuationService();
        $request = new ValuationRequest('Zara', 'dresses', Condition::New);

        // Assuming base price for dresses is 20.0
        $this->assertEquals(20.0, $service->estimate($request));
    }

    public function testEstimateReturnsDefaultPriceForUnknownCategory(): void
    {
        $service = new BaseValuationService();
        $request = new ValuationRequest('Zara', 'unknown_category', Condition::New);

        // Assuming default fallback is 10.0
        $this->assertEquals(10.0, $service->estimate($request));
    }
}
