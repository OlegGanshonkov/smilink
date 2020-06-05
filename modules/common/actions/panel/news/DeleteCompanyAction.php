<?php

namespace app\modules\common\actions\panel\news;

use app\modules\common\actions\BaseAction;
use app\modules\panel\models\News;
use app\modules\panel\models\NewsCompanyRelation;

/**
 * Class DeleteAction
 *
 * @package app\modules\common\actions\panel\user
 */
class DeleteCompanyAction extends BaseAction
{
    /**
     * @param $id
     * @param $companyId
     * @return mixed
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function run($id, $companyId)
    {
        if ($news = NewsCompanyRelation::findOne(['news'=>$id, 'company' => $companyId])) {
            if ($news->delete()) {
                return $this->controller->redirect([
                    '/panel/news/company/'.$companyId
                ]);
            }
        }
    }
}