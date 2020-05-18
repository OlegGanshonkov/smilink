<?php

namespace app\controllers\api\v1;

use app\controllers\api\BaseApiController;
use app\modules\panel\models\NewsSearch;
use Yii;
use yii\data\ActiveDataProvider;
use yii\rest\ViewAction;
use yii\rest\IndexAction;

/**
 * Class NewsController
 * @package app\controllers\api\v1
 */
class NewsController extends BaseApiController
{
    /**
     * @var string
     */
    public $modelClass = NewsSearch::class;

    /**
     * @var array
     */
    public $queryParams = [];

    /**
     * @inheritdoc
     */
    public function actions()
    {
        return [
            'index' => [
                'class' => IndexAction::class,
                'modelClass' => $this->modelClass,
                'prepareDataProvider' => function () {
                    return $this->prepareData();
                }
            ],
            'view' => [
                'class' => ViewAction::class,
                'modelClass' => $this->modelClass,
            ],
        ];
    }

    /**
     * @return array
     */
    protected function prepareData()
    {
        $modelClass = $this->modelClass;
        /** @var NewsSearch $model */
        $searchModel = new $modelClass();
        $dataProvider =  $searchModel->search($this->queryParams);
        return [
            'models' => array_values($dataProvider->models),
            'totalCount' => $dataProvider->getTotalCount()
        ];
    }

}