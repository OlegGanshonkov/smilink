<?php

namespace app\components\helpers;

use yii;

/**
 * Class ParamsHelper
 *
 * @package app\componets\helpers
 */
class ParamsHelper
{
    /**
     * @param $paramsValue
     * @return mixed
     */
    public static function getParam($paramsValue)
    {
        if (isset(Yii::$app->params[$paramsValue])) {
            return Yii::$app->params[$paramsValue];
        }
        return false;
    }
}