<?php

namespace app\modules\common\actions\panel\user;

use app\models\User;
use app\modules\common\actions\BaseAction;

/**
 * Class UpdateAction
 *
 * @package app\modules\common\actions\panel\user
 */
class UpdateAction extends BaseAction
{
    /**
     * @param $id
     * @return mixed
     * @throws \Exception
     */
    public function run($id)
    {
        $trx = Yii::$app->getDb()->beginTransaction(Transaction::SERIALIZABLE);

        try {
            if ($model = User::findOne($id)) {
                if ($model->load(Yii::$app->request->post())) {
                    $model->setPassword($model->password);
                    $model->generateAuthKey();
                    if ($model->save()) {
                        if ($model->info->load(Yii::$app->request->post())) {
                            $model->info->setAttribute('user_id', $model->id);
                            if ($model->info->save()) {
                                $trx->commit();
                                return $this->render('update', [
                                    'model' => $model,
                                    'info' => $model->info
                                ]);
                            }
                        } else {
                            throw new \Exception('Данные не передены', 500);
                        }
                    }
                }
            }
        } catch (\Exception $exception) {
            $trx->rollBack();
            throw new \Exception($exception->getMessage());
        }
    }
}