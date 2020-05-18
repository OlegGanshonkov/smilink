<?php

namespace app\modules\common\actions\panel\newsCompany;

use app\modules\common\actions\BaseAction;
use app\modules\panel\models\NewsCompany;

/**
 * Class DeleteAction
 *
 * @package app\modules\common\actions\panel\newsCompany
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
        if ($news = NewsCompany::findOne($id)) {
            if ($news->delete()) {
                return $this->controller->redirect([
                    'index'
                ]);
            }
        }
    }
}