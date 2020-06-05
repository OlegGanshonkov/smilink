<?php

namespace app\modules\panel\controllers;

use app\modules\panel\models\NewsCategory;
use yii\helpers\ArrayHelper;
use app\modules\panel\models\NewsSearch;
use yii;

/**
 * News controller for the `panel` module
 */
class NewsController extends BaseController
{

    /**
     * @return array
     */
    public function actions()
    {
        return [
            'create' => [
                'class' => 'app\modules\common\actions\panel\news\CreateAction',
                'popup' => true,
                'title' => 'Создание новости'
            ],
            'create-form' => [
                'class' => 'app\modules\common\actions\panel\news\CreateAction',
                'popup' => false
            ],
            'update' => [
                'class' => 'app\modules\common\actions\panel\news\UpdateAction',
                'popup' => true,
                'title' => 'Обновление новости'
            ],
            'update-form' => [
                'class' => 'app\modules\common\actions\panel\news\UpdateAction',
                'popup' => false
            ],
            'delete' => [
                'class' => 'app\modules\common\actions\panel\news\DeleteAction'
            ],
            'delete-company' => [
                'class' => 'app\modules\common\actions\panel\news\DeleteCompanyAction'
            ]
        ];
    }

    /**
     * Lists all User models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new NewsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $newsCategoryDataProvider = new yii\data\ActiveDataProvider([
            'query' => NewsCategory::find(),
        ]);
        $category = ArrayHelper::map(
            NewsCategory::find()->asArray()->all(), 'id', 'name'
        );

        return $this->render('index', compact(
            'dataProvider', 'searchModel', 'category', 'newsCategoryDataProvider'
        ));
    }

    /**
     * Lists all news filtered by company
     * @param $id
     * @return mixed
     */
    public function actionCompany($id)
    {
        $searchModel = new NewsSearch();
        $searchModel->company = $id;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('company', compact(
            'dataProvider', 'searchModel'
        ));
    }
}