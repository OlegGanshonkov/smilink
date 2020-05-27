<?php

namespace app\controllers;

use app\components\headers\TextPlainHeader;
use app\components\helpers\ParamsHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii;

/**
 * Class RobotsController
 *
 * @package app\controllers
 */
class RobotsController extends Controller
{
    /**
     * @return mixed
     * @throws NotFoundHttpException
     */
    public function actionIndex()
    {
        if ($robots = ParamsHelper::getParam('seo_robots')) {
            Yii::$app->response->format  = TextPlainHeader::TEXT;
            Yii::$app->response->content = $robots;
        } else {
            throw new NotFoundHttpException('Not Found', 404);
        }
    }
}
