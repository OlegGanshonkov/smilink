<?php

namespace app\modules\panel\controllers;

use yii;
use app\models\UserSearch;

/**
 * Default controller for the `panel` module
 */
class DefaultController extends BaseController
{

    /**
     * @return array
     */
    public function actions()
    {
        return [
            'search-user' => [
                'class' => 'app\modules\common\actions\panel\SearchUserAction'
            ],
            'create-user' => [
                'class' => 'app\modules\common\actions\panel\user\CreateAction'
            ],
            'update-user' => [
                'class' => 'app\modules\common\actions\panel\user\UpdateAction'
            ],
            'delete-user' => [
                'class' => 'app\modules\common\actions\panel\user\DeleteAction'
            ]
        ];
    }

    /**
     * Lists all User models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
}