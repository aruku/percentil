<?php

namespace App\Service\Valuation\Decorator;

use App\Dto\ValuationRequest;
use App\Service\Valuation\ValuationServiceInterface;

abstract class AbstractValuationDecorator implements ValuationServiceInterface
{
    public function __construct(
        protected ValuationServiceInterface $innerService,
    ) {
    }

    public function estimate(ValuationRequest $request): float
    {
        return $this->innerService->estimate($request);
    }
}
