<?php

namespace App\Tests\Service\Valuation\Decorator;

use App\Dto\Condition;
use App\Dto\ValuationRequest;
use App\Service\Valuation\Decorator\ConditionMultiplierDecorator;
use App\Service\Valuation\ValuationServiceInterface;
use PHPUnit\Framework\TestCase;

class ConditionMultiplierDecoratorTest extends TestCase
{
    public function testEstimateAppliesMultiplierForNewCondition(): void
    {
        $innerMock = $this->createMock(ValuationServiceInterface::class);
        $innerMock->method('estimate')->willReturn(100.0);

        $decorator = new ConditionMultiplierDecorator($innerMock);
        $request = new ValuationRequest('Brand', 'Category', Condition::New);

        // New condition multiplies by 1.5 -> 150.0
        $this->assertEquals(150.0, $decorator->estimate($request));
    }

    public function testEstimateAppliesMultiplierForFairCondition(): void
    {
        $innerMock = $this->createMock(ValuationServiceInterface::class);
        $innerMock->method('estimate')->willReturn(100.0);

        $decorator = new ConditionMultiplierDecorator($innerMock);
        $request = new ValuationRequest('Brand', 'Category', Condition::Fair);

        $this->assertEquals(70.0, $decorator->estimate($request));
    }

    public function testEstimateDoesNotApplyMultiplierForGoodCondition(): void
    {
        $innerMock = $this->createMock(ValuationServiceInterface::class);
        $innerMock->method('estimate')->willReturn(100.0);

        $decorator = new ConditionMultiplierDecorator($innerMock);
        $request = new ValuationRequest('Brand', 'Category', Condition::Good);

        $this->assertEquals(100.0, $decorator->estimate($request));
    }
}
