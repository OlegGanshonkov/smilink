<?php

namespace app\modules\panel\controllers;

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
            'search-news' => [
                'class' => 'app\modules\common\actions\panel\news\SearchAction'
            ],
            'create-news' => [
                'class' => 'app\modules\common\actions\panel\news\CreateAction'
            ],
            'update-news' => [
                'class' => 'app\modules\common\actions\panel\news\UpdateAction'
            ],
            'delete-news' => [
                'class' => 'app\modules\common\actions\panel\news\DeleteAction'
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

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
}