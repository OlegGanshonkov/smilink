<?php

namespace app\modules\common\actions\panel\news;

use app\modules\common\actions\BaseAction;
use app\modules\panel\models\News;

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
        if ($news = News::findOne($id)) {
            if ($news->delete()) {
                return $this->controller->redirect([
                    'index'
                ]);
            }
        }
    }
}