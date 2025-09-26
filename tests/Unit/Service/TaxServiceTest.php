<?php

namespace App\Tests\Unit\Service;

use App\Service\TaxService;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class TaxServiceTest extends KernelTestCase {
    public function testGetNetSalary() : void {
        $result = (new TaxService)->getNetSalary(1000);
        $this->assertSame(960.0, $result);
    }
}
