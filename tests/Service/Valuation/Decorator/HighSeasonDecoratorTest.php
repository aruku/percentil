<?php

namespace App\Tests\Service\Valuation\Decorator;

use App\Dto\Condition;
use App\Dto\ValuationRequest;
use App\Service\Valuation\Decorator\HighSeasonDecorator;
use App\Service\Valuation\ValuationServiceInterface;
use PHPUnit\Framework\TestCase;
use Psr\Clock\ClockInterface;

class HighSeasonDecoratorTest extends TestCase
{
    public function testEstimateAddsBonusDuringHighSeason(): void
    {
        $innerMock = $this->createMock(ValuationServiceInterface::class);
        $innerMock->method('estimate')->willReturn(100.0);

        // Mock Clock to return a winter month (e.g., January)
        $clockMock = $this->createMock(ClockInterface::class);
        $clockMock->method('now')->willReturn(new \DateTimeImmutable('2024-01-15'));

        $decorator = new HighSeasonDecorator($innerMock, $clockMock);
        // Jackets are high season in Winter
        $request = new ValuationRequest('Brand', 'jackets', Condition::Good);

        // Bonus of 20 (arbitrary rule for test) -> 120.0
        $this->assertEquals(120.0, $decorator->estimate($request));
    }

    public function testEstimateIgnoresBonusOffSeason(): void
    {
        $innerMock = $this->createMock(ValuationServiceInterface::class);
        $innerMock->method('estimate')->willReturn(100.0);

        // Mock Clock to return a summer month (e.g., July)
        $clockMock = $this->createMock(ClockInterface::class);
        $clockMock->method('now')->willReturn(new \DateTimeImmutable('2024-07-15'));

        $decorator = new HighSeasonDecorator($innerMock, $clockMock);
        $request = new ValuationRequest('Brand', 'jackets', Condition::Good);

        $this->assertEquals(100.0, $decorator->estimate($request));
    }
}
