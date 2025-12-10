<?php

namespace App\Service\Valuation;

use App\Dto\ValuationRequest;

interface ValuationServiceInterface
{
    public function estimate(ValuationRequest $request): float;
}
