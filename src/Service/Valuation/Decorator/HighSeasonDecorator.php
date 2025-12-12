<?php

namespace App\Service\Valuation\Decorator;

use App\Dto\ValuationRequest;
use App\Service\Valuation\ValuationServiceInterface;
use Psr\Clock\ClockInterface;

class HighSeasonDecorator extends AbstractValuationDecorator
{
    private const HIGH_SEASON_BONUS = 20.0;

    private const SEASON_MAP = [
        'jackets' => [11, 12, 1, 2], // Winter
        'coats' => [11, 12, 1, 2],
        'dresses' => [5, 6, 7, 8],   // Summer
        'shorts' => [5, 6, 7, 8],
    ];

    public function __construct(
        ValuationServiceInterface $innerService,
        private ClockInterface $clock,
    ) {
        parent::__construct($innerService);
    }

    public function estimate(ValuationRequest $request): float
    {
        $price = $this->innerService->estimate($request);
        $currentMonth = (int) $this->clock->now()->format('n');
        $category = strtolower($request->category);

        if (isset(self::SEASON_MAP[$category]) && in_array($currentMonth, self::SEASON_MAP[$category])) {
            $price += self::HIGH_SEASON_BONUS;
        }

        return $price;
    }
}
