<?php

namespace app\modules\panel\controllers;

use app\modules\panel\models\NewsCategory;
use yii\data\ActiveDataProvider;

/**
 * NewsCategory controller for the `panel` module
 */
class NewsCategoryController extends BaseController
{

    /**
     * @return array
     */
    public function actions()
    {
        return [
            'create' => [
                'class' => 'app\modules\common\actions\panel\newsCategory\CreateAction',
                'popup' => true,
                'title' => 'Создание категории новости'
            ],
            'create-form' => [
                'class' => 'app\modules\common\actions\panel\newsCategory\CreateAction',
                'popup' => false
            ],
            'update' => [
                'class' => 'app\modules\common\actions\panel\newsCategory\UpdateAction',
                'popup' => true,
                'title' => 'Обновление категории новости'
            ],
            'update-form' => [
                'class' => 'app\modules\common\actions\panel\newsCategory\UpdateAction',
                'popup' => false
            ],
            'delete' => [
                'class' => 'app\modules\common\actions\panel\newsCategory\DeleteAction'
            ],
            'get-category' => [
                'class' => 'app\modules\common\actions\panel\newsCategory\GetCategoryAction'
            ]
        ];
    }

    /**
     * Lists all User models.
     * @return mixed
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => NewsCategory::find(),
        ]);
        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }
}