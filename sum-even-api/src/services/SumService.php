<?php

namespace app\src\services;

use app\src\dto\NumbersDTO;

class SumService implements SumServiceInterface
{
    /**
     * Calculate sum of even numbers
     * @param NumbersDTO $dto
     * @return int
     */
    public function sumEven(NumbersDTO $dto): int
    {
        $sum = 0;
        foreach ($dto->numbers as $number) {
            if (is_numeric($number) && $number % 2 === 0) {
                $sum += $number;
            }
        }

        return $sum;
    }
}
