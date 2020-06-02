<?php

namespace app\controllers\api;

use yii\filters\ContentNegotiator;
use yii\filters\VerbFilter;
use yii\rest\ActiveController;
use yii\web\Response;

/**
 * Class BaseApiController
 * @package app\controllers\api
 */
class BaseApiController extends ActiveController
{
    /**
     * @return array
     */
    public function behaviors()
    {
        return [
            'contentNegotiator' => [
                'class' => ContentNegotiator::class,
                'formats' => [
                    'application/json' => Response::FORMAT_JSON
                ],
            ],
            [
                'class' => VerbFilter::className(),
                'actions' => $this->verbs(),
            ],
        ];
    }
}