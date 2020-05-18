<?php

namespace app\modules\panel\controllers;

use app\modules\panel\models\NewsCompanySearch;
use yii;

/**
 * NewsCompany controller for the `panel` module
 */
class NewsCompanyController extends BaseController
{
    /**
     * @return array
     */
    public function actions()
    {
        return [
            'create' => [
                'class' => 'app\modules\common\actions\panel\newsCompany\CreateAction',
                'popup' => true,
                'title' => 'Создание новой компании'
            ],
            'create-form' => [
                'class' => 'app\modules\common\actions\panel\newsCompany\CreateAction',
                'popup' => false
            ],
            'update' => [
                'class' => 'app\modules\common\actions\panel\newsCompany\UpdateAction',
                'popup' => true,
                'title' => 'Обновление компании'
            ],
            'update-form' => [
                'class' => 'app\modules\common\actions\panel\newsCompany\UpdateAction',
                'popup' => false
            ],
            'delete' => [
                'class' => 'app\modules\common\actions\panel\newsCompany\DeleteAction'
            ]
        ];
    }

    /**
     * Lists all NewsCompany models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new NewsCompanySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
}