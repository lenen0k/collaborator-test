<?php

namespace app\validators;

use yii\base\Model;

class NumbersValidator extends Model
{
    /**
     * @var array|null
     */
    public ?array $numbers;

    /**
     * Validation rules
     * @return array
     */
    public function rules(): array
    {
        return [
            ['numbers', 'required'],
            ['numbers', 'each', 'rule' => ['integer']],
        ];
    }
}
