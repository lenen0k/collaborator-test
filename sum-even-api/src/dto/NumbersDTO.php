<?php

namespace app\src\dto;

class NumbersDTO
{
    /** @var array<int> */
    public array $numbers;


    public function __construct(array $numbers)
    {
        $this->numbers = $numbers;
    }
}
