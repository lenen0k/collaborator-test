<?php

namespace tests\unit\src\services;

use PHPUnit\Framework\TestCase;
use app\src\services\SumService;
use app\src\dto\NumbersDTO;

class SumServiceTest extends TestCase
{
    public function testSumEvenWithIntegers()
    {
        $service = new SumService();
        $dto = new NumbersDTO([1, 2, 3, 4, 5, 6]);
        $this->assertEquals(12, $service->sumEven($dto));
    }

    public function testSumEvenWithInvalidValues()
    {
        $service = new SumService();
        $dto = new NumbersDTO(["2", "3", 4, 5, "x", 8]);
        $this->assertEquals(14, $service->sumEven($dto));
    }

    public function testSumEvenWithOddNumbersOnly()
    {
        $dto = new NumbersDTO([1, 3, 5]);
        $service = new SumService();

        $this->assertEquals(0, $service->sumEven($dto));
    }

    public function testSumEvenWithEmptyArray()
    {
        $dto = new NumbersDTO([]);
        $service = new SumService();

        $this->assertEquals(0, $service->sumEven($dto));
    }
}
