<?php

namespace app\src\services;

use app\src\dto\NumbersDTO;

interface SumServiceInterface
{
    public function sumEven(NumbersDTO $dto): int;
}