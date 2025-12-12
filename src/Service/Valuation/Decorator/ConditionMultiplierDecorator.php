<?php

namespace App\Service\Valuation\Decorator;

use App\Dto\Condition;
use App\Dto\ValuationRequest;

class ConditionMultiplierDecorator extends AbstractValuationDecorator
{
    private const NEW_CONDITION_MULTIPLIER = 1.5;
    private const FAIR_CONDITION_MULTIPLIER = 0.7;

    public function estimate(ValuationRequest $request): float
    {
        $price = $this->innerService->estimate($request);

        if (Condition::New === $request->condition) {
            $price *= self::NEW_CONDITION_MULTIPLIER;
        }
        if (Condition::Fair === $request->condition) {
            $price *= self::FAIR_CONDITION_MULTIPLIER;
        }

        return $price;
    }
}
