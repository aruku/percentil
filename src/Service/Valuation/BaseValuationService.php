<?php

namespace App\Service\Valuation;

use App\Dto\ValuationRequest;

class BaseValuationService implements ValuationServiceInterface
{
    private const BASE_PRICES = [
        'dresses' => 20.0,
        'shirts' => 15.0,
        'pants' => 18.0,
        'jackets' => 35.0,
    ];

    private const DEFAULT_PRICE = 10.0;

    public function estimate(ValuationRequest $request): float
    {
        return self::BASE_PRICES[strtolower($request->category)] ?? self::DEFAULT_PRICE;
    }
}
