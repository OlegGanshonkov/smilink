<?php

namespace app\modules\common\actions;

use app\modules\common\actions\BaseAction;
use yii\web\NotFoundHttpException;

/**
 * Class DeleteAction
 *
 * @package app\modules\common\actions\panel
 */
class DeleteAction extends BaseAction
{
    /**
     * @param $id
     * @return mixed
     * @throws NotFoundHttpException
     */
    public function run($id)
    {
        if (($model = $this->controller->modelClass::findOne($id)) !== null) {
            if ($model->delete()) {
                return $this->controller->redirect([
                    'index'
                ]);
            }
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}