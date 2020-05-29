<?php

namespace app\modules\panel\models;

use yii\db\ActiveRecord;
use yii;

/**
 * Class StatsActiveRecord
 *
 * @package app\modules\panel\models
 */
class StatsActiveRecord extends ActiveRecord
{
    /**
     * @return mixed
     */
    public static function getDb()
    {
        return Yii::$app->get('statsDb');
    }
}