<?php

namespace tests\unit\controllers;

use Yii;
use yii\web\Request;
use yii\web\Response;
use app\controllers\ApiController;
use app\src\services\SumService;
use PHPUnit\Framework\TestCase;

class ApiControllerTest extends TestCase
{
    private ApiController $controller;

    protected function setUp(): void
    {
        parent::setUp();

        $this->controller = new ApiController(
            'api',
            Yii::$app,
            new SumService()
        );
    }

    public function testSumEvenValidRequest()
    {
        Yii::$app->set('request', new Request([
            'bodyParams' => ['numbers' => [1, 2, 3, 4, 6]],
        ]));
        Yii::$app->set('response', new Response());

        $result = $this->controller->actionSumEven();

        $this->assertEquals(['sum' => 12], $result);
    }

    public function testSumEvenInvalidRequest()
    {
        Yii::$app->set('request', new Request([
            'bodyParams' => ['numbers' => ['x', 'y']],
        ]));
        Yii::$app->set('response', new Response());

        $result = $this->controller->actionSumEven();

        $this->assertArrayHasKey('errors', $result);
        $this->assertEquals(400, Yii::$app->response->statusCode);
    }
}
