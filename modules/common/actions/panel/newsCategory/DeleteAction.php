<?php

namespace app\modules\common\actions\panel\newsCategory;

use app\modules\common\actions\BaseAction;
use app\modules\panel\models\NewsCategory;

/**
 * Class DeleteAction
 *
 * @package app\modules\common\actions\panel\user
 */
class DeleteAction extends BaseAction
{
    /**
     * @param $id
     * @return mixed
     * @throws \Exception
     */
    public function run($id)
    {
        if ($news = NewsCategory::findOne($id)) {
            if ($news->delete()) {
                return $this->controller->redirect([
                    'index'
                ]);
            }
        }
    }
}