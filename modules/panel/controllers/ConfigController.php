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
     * @var object
     */
    public $configManager, $models;

    /**
     * @return \yii\web\Response
     */
    public function init()
    {
        /* @var $configManager \yii2tech\config\Manager */
        $this->configManager = Yii::$app->get('configManager');

        $this->models = $this->configManager->getItems();

        if (Model::loadMultiple($this->models, Yii::$app->request->post()) && Model::validateMultiple($this->models)) {
            $this->configManager->saveValues();
            Yii::$app->session->setFlash(
                'success',
                'Настройки конфигурации успешно обновлены.'
            );
            return $this->refresh();
        }
    }

    /**
     * Performs batch update of application configuration records.
     */
    public function actionNews()
    {
        return $this->render('news', [
            'models' => $this->models,
        ]);
    }

    /**
     * Performs batch update of application configuration records.
     */
    public function actionSeo()
    {
        return $this->render('seo', [
            'models' => $this->models,
        ]);
    }

    /**
     * Performs batch update of application configuration records.
     */
    public function actionStat()
    {
        return $this->render('stat', [
            'models' => $this->models,
        ]);
    }

    /**
     * Performs batch update of application configuration records.
     */
    public function actionTeaser()
    {
        return $this->render('teaser', [
            'models' => $this->models,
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