<?php

namespace app\modules\common\actions\panel\newsCompany;

use app\modules\panel\models\NewsCompany;
use yii;
use app\modules\common\actions\BaseAction;
use yii\db\Transaction;

/**
 * Class UpdateAction
 *
 * @package app\modules\common\actions\panel\newsCompany
 */
class UpdateAction extends BaseAction
{
    /**
     * @var string
     */
    public $title;

    /**
     * @var integer
     */
    public $popup;

    /**
     * @param $id
     * @param bool $success
     * @return string
     * @throws \Exception
     */
    public function run($id, $success = false)
    {
        $category = null;
        $trx = Yii::$app->getDb()->beginTransaction(Transaction::SERIALIZABLE);

        list($title) = [
            $this->title
        ];

        try {
            if ($model = NewsCompany::findOne($id)) {
                if ($model->load(Yii::$app->request->post())) {
                    if ($model->validate()) {
                        if ($model->save()) {
                            $success = true;
                        } else {
                            throw new \Exception('News not saved', 500);
                        }
                    }
                }
                if ($success) {
                    $trx->commit();
                }
                if ($this->popup) {
                    return $this->controller->renderAjax('popups/update-form', compact(
                        'model', 'success', 'id', 'title'
                    ));
                } else {
                    return $this->controller->renderAjax('update', compact(
                        'model', 'success', 'id', 'category'
                    ));
                }
            } else {
                throw new \Exception('Not found', 404);
            }
        } catch (\Exception $exception) {
            $trx->rollBack();
            throw new \Exception($exception->getMessage());
        }
    }
}