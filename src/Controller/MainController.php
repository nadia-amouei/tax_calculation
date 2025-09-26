<?php

namespace App\Controller;

use App\Service\TaxService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MainController extends AbstractController
{
    #[Route('/{salary}', name: 'app_main')]
    public function index(int $salary): Response
    {
        $taxCalculationService = new TaxService();
        $netSalary = $taxCalculationService->getNetSalary($salary);
        return $this->json(['Net Salary' => $netSalary , 'Gross Salary'=> $salary]);
    }
}
