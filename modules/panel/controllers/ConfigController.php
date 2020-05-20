<?php

namespace app\modules\panel\controllers;

use Yii;
use yii\base\Model;

/**
 * Class ConfigController
 *
 * @package app\modules\panel\controllers
 */
class ConfigController extends BaseController
{
    /**
     * Performs batch update of application configuration records.
     */
    public function actionIndex()
    {
        /* @var $configManager \yii2tech\config\Manager */
        $configManager = Yii::$app->get('configManager');

        $models = $configManager->getItems();

        if (Model::loadMultiple($models, Yii::$app->request->post()) && Model::validateMultiple($models)) {
            $configManager->saveValues();
            Yii::$app->session->setFlash(
                'success',
                'Настройки конфигурации успешно обновлены.'
            );

            return $this->refresh();
        }

        return $this->render('index', [
            'models' => $models,
        ]);
    }

    /**
     * Restores default values for the application configuration.
     */
    public function actionDefault()
    {
        /* @var $configManager \yii2tech\config\Manager */
        $configManager = Yii::$app->get('configManager');
        $configManager->clearValues();
        Yii::$app->session->setFlash(
            'success',
            'Значения по умолчанию успешно восстановлены.'
        );

        return $this->redirect(['index']);
    }
}