<?php

namespace app\controllers;

use app\src\dto\NumbersDTO;
use app\src\services\SumService;
use app\validators\NumbersValidator;
use Yii;
use yii\base\InvalidConfigException;
use yii\rest\Controller;

class ApiController extends Controller
{
    /**
     * @var SumService
     */
    private SumService $sumService;

    /**
     * @param $id
     * @param $module
     * @param SumService $sumService
     * @param $config
     */
    public function __construct($id, $module, SumService $sumService, $config = [])
    {
        $this->sumService = $sumService;
        parent::__construct($id, $module, $config);
    }

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // Delete RateLimiter
        unset($behaviors['rateLimiter']);

        return $behaviors;
    }

    /**
     * @return array[]
     */
    public function verbs(): array
    {
        return [
            'sum-even' => ['POST'],
        ];
    }

    /**
     * @return array
     * @throws InvalidConfigException
     */
    public function actionSumEven(): array
    {
        $body = Yii::$app->request->getBodyParams();

        $validator = new NumbersValidator();
        $validator->numbers = $body['numbers'] ?? null;

        if (!$validator->validate()) {
            Yii::$app->response->statusCode = 400;
            return ['errors' => $validator->getErrors()];
        }

        $dto = new NumbersDTO($validator->numbers);
        $sum = $this->sumService->sumEven($dto);

        return ['sum' => $sum];
    }
}