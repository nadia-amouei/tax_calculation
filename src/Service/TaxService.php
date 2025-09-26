<?php

namespace App\Service;

class TaxService
{

    public function getNetSalary(float $grossSalary): float
    {
        $taxReduction = ($grossSalary * 4) / 100;

        return $grossSalary - $taxReduction;
    }
}
