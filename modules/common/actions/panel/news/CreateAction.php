<?php

namespace app\modules\common\actions\panel\news;

use app\modules\panel\models\News;
use app\modules\panel\models\NewsCategory;
use app\modules\panel\models\NewsCompany;
use yii;
use yii\db\Transaction;
use app\modules\common\actions\BaseAction;
use yii\helpers\ArrayHelper;

/**
 * Class CreateAction
 *
 * @package app\modules\common\actions\panel\news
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
        $trx = Yii::$app->getDb()->beginTransaction(Transaction::SERIALIZABLE);

        list($title, $model, $category, $company) = [
            $this->title,
            new News(),
            ArrayHelper::map(NewsCategory::find()->asArray()->all(), 'id', 'name'),
            ArrayHelper::map(NewsCompany::find()->asArray()->all(), 'id', 'name')
        ];

        try {
            if ($model->load(Yii::$app->request->post())) {
                if ($model->validate()) {
                    if ($model->save()) {
                        $model = new News();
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
                    'model', 'success', 'id', 'title'
                ));
            } else {
                return $this->controller->renderAjax('create', compact(
                    'model', 'success', 'id', 'category', 'company'
                ));
            }
        } catch (\Exception $exception) {
            $trx->rollBack();
            throw new \Exception($exception->getMessage());
        }
    }
}