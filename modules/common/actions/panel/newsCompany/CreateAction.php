<?php

namespace app\modules\common\actions\panel\newsCompany;

use app\modules\panel\models\News;
use app\modules\panel\models\NewsCompany;
use yii;
use yii\db\Transaction;
use app\modules\common\actions\BaseAction;

/**
 * Class CreateAction
 *
 * @package app\modules\common\actions\panel\newsCompany
 */
class CreateAction extends BaseAction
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
     * @param bool $success
     * @return string
     * @throws \Exception
     */
    public function run($success = false)
    {
        $id = null;
        $category = null;
        $trx = Yii::$app->getDb()->beginTransaction(Transaction::SERIALIZABLE);

        list($title, $model) = [
            $this->title, new NewsCompany()
        ];

        try {
            if ($model->load(Yii::$app->request->post())) {
                if ($model->validate()) {
                    if ($model->save()) {
                        $model = new NewsCompany();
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
                return $this->controller->renderAjax('popups/create-form', compact(
                    'model', 'success', 'id', 'title', 'category'
                ));
            } else {
                return $this->controller->renderAjax('create', compact(
                    'model', 'success', 'id', 'category'
                ));
            }
        } catch (\Exception $exception) {
            $trx->rollBack();
            throw new \Exception($exception->getMessage());
        }
    }
}