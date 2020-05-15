<?php

namespace app\modules\common\actions\panel\newsCategory;

use app\modules\common\actions\BaseAction;
use app\modules\panel\models\NewsCategory;
use yii\web\Response;
use yii;

/**
 * Class GetCategoryAction
 *
 * @package app\modules\common\actions\panel\newsCategory
 */
class GetCategoryAction extends BaseAction
{
    /**
     * @inheritdoc
     */
    public function init()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
    }

    /**
     * @param $id
     * @return mixed
     * @throws \Exception
     */
    public function run($id)
    {
        if ($cat = NewsCategory::findOne($id)) {
            return $cat;
        }
    }
}