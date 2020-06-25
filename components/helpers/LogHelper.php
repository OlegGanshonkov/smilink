<?php

namespace app\components\helpers;

use yii;

/**
 * Class LogHelper
 *
 * @package app\componets\helpers
 */
class LogHelper
{
    /**
     * @param $exception
     */
    public static function setError($exception)
    {
        return
            Yii::error($exception->getMessage(), implode('', [
                $exception->getFile(), ' :',
                $exception->getLine()
            ]
        ));
    }
}