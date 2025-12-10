<?php

namespace App\Tests\Service\Valuation\Decorator;

use App\Dto\Condition;
use App\Dto\ValuationRequest;
use App\Service\Valuation\Decorator\BrandBonusDecorator;
use App\Service\Valuation\ValuationServiceInterface;
use PHPUnit\Framework\TestCase;

class BrandBonusDecoratorTest extends TestCase
{
    public function testEstimateAddsBonusForZara(): void
    {
        $innerMock = $this->createMock(ValuationServiceInterface::class);
        $innerMock->method('estimate')->willReturn(100.0);

        $decorator = new BrandBonusDecorator($innerMock);
        $request = new ValuationRequest('Zara', 'dresses', Condition::New);

        // Zara adds 10% -> 100 + 10 = 110
        $this->assertEquals(110.0, $decorator->estimate($request));
    }

    public function testEstimateDoesNotAddBonusForOtherBrands(): void
    {
        $innerMock = $this->createMock(ValuationServiceInterface::class);
        $innerMock->method('estimate')->willReturn(100.0);

        $decorator = new BrandBonusDecorator($innerMock);
        $request = new ValuationRequest('H&M', 'dresses', Condition::New);

        $this->assertEquals(100.0, $decorator->estimate($request));
    }
}
