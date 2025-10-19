<?php

namespace tests\unit\validators;

use app\validators\NumbersValidator;
use PHPUnit\Framework\TestCase;

class NumbersValidatorTest extends TestCase
{
    public function testValidatorPassesWithValidData()
    {
        $validator = new NumbersValidator();
        $validator->numbers = [1, 2, 3];

        $this->assertTrue($validator->validate());
        $this->assertEmpty($validator->getErrors());
    }

    public function testValidatorFailsWhenEmpty()
    {
        $validator = new NumbersValidator();
        $validator->numbers = null;

        $this->assertFalse($validator->validate());
        $this->assertArrayHasKey('numbers', $validator->getErrors());
    }

    public function testValidatorFailsWithInvalidData()
    {
        $validator = new NumbersValidator();
        $validator->numbers = [1, 'x', 3];

        $this->assertFalse($validator->validate());
        $this->assertArrayHasKey('numbers', $validator->getErrors());
    }
}
