<?php

namespace App\Service\Valuation\Decorator;

use App\Dto\ValuationRequest;

class BrandBonusDecorator extends AbstractValuationDecorator
{
    private const BRAND_BONUS_PERCENTAGE = 0.10; // 10%
    private const BONUS_BRANDS = ['zara', 'mango', 'desigual'];

    public function estimate(ValuationRequest $request): float
    {
        $price = $this->innerService->estimate($request);

        if (in_array(strtolower($request->brand), self::BONUS_BRANDS)) {
            $price += $price * self::BRAND_BONUS_PERCENTAGE;
        }

        return $price;
    }
}
