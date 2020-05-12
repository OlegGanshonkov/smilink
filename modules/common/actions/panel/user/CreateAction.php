<?php

namespace app\modules\common\actions\panel\user;

use yii;
use app\models\User;
use yii\db\Transaction;
use app\models\UserInfo;
use yii\helpers\Html;
use app\modules\common\actions\BaseAction;

/**
 * Class CreateAction
 *
 * @package app\modules\common\actions\panel\user
 */
class CreateAction extends BaseAction
{
    /**
     * @return mixed
     * @throws \Exception
     */
    public function run()
    {
        $trx = Yii::$app->getDb()->beginTransaction(Transaction::SERIALIZABLE);

        $model = new User();
        $info  = new UserInfo();

        try {
            if ($model->load(Yii::$app->request->post())) {
                if ($model->validate()) {
                    $model->setPassword($model->password);
                    $model->generateAuthKey();
                    if ($model->save()) {
                        if ($info->load(Yii::$app->request->post())) {
                            $info->setAttribute('user_id', $model->id);
                            if ($info->save()) {
                                $trx->commit();
                                return $this->redirect([
                                    'index'
                                ]);
                            }
                        } else {
                            throw new \Exception('Данные не передены', 500);
                        }
                    }
                } else {
                    throw new \Exception(implode('', [
                        "Ошибка валидации", Html::errorSummary($model)
                    ]), 500);
                }
            }
            return $this->controller->render('create', compact(
                'model', 'info'
            ));
        } catch (\Exception $exception) {
            $trx->rollBack();
            throw new \Exception($exception->getMessage());
        }
    }
}