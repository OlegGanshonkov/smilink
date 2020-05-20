<?php

namespace app\modules\panel\controllers;

use app\modules\panel\models\StatsSearch;
use yii;

/**
 * Stats controller for the `panel` module
 */
class StatsController extends BaseController
{
    /**
     * Lists all Stats models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new StatsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', compact(
            'dataProvider',
            'searchModel'
        ));
    }
}