<?php

namespace app\modules\common\actions\panel\user;

use app\modules\common\actions\BaseAction;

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
        if ($this->findModel($id)->delete()) {
            return $this->redirect([
                'index'
            ]);
        }
    }
}