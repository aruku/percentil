<?php

namespace App\Controller;

use App\Dto\ValuationRequest;
use App\Entity\ValuationLog;
use App\Service\Valuation\BaseValuationService;
use App\Service\Valuation\Decorator\BrandBonusDecorator;
use App\Service\Valuation\Decorator\ConditionMultiplierDecorator;
use App\Service\Valuation\Decorator\HighSeasonDecorator;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Clock\ClockInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

class ValuationController extends AbstractController
{
    #[Route('/api/v1/valuation/estimate', methods: ['POST'])]
    public function estimate(
        #[MapRequestPayload] ValuationRequest $valuationRequest,
        ClockInterface $clock,
        EntityManagerInterface $entityManager,
        #[Autowire('%app.enable_valuation_logging%')] bool $enableLogging,
    ): JsonResponse {
        $service = new BaseValuationService();

        $service = new BrandBonusDecorator($service);

        $service = new ConditionMultiplierDecorator($service);

        $service = new HighSeasonDecorator($service, $clock);

        $price = $service->estimate($valuationRequest);

        if ($enableLogging) {
            $log = new ValuationLog();
            $log->setBrand($valuationRequest->brand);
            $log->setCategory($valuationRequest->category);
            $log->setCondition($valuationRequest->condition->value);
            $log->setEstimatedPrice($price);

            $entityManager->persist($log);
            $entityManager->flush();
        }

        return $this->json([
            'status' => 'success',
            'data' => [
                'estimated_price_min' => round($price * 0.9, 2),
                'estimated_price_max' => round($price * 1.1, 2),
                'currency' => 'EUR',
            ],
        ]);
    }
}
