<?php

namespace app\controllers\api\v1;

use app\controllers\api\BaseApiController;
use app\job\NewsViewJob;
use app\modules\panel\models\News;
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
                'findModel' => function ($id) {
                    return $this->findModel($id);
                },
                'modelClass' => News::class
            ],
        ];
    }

    /**
     * @return array
     */
    protected function prepareData()
    {
        $modelClass = $this->modelClass;
        /** @var NewsSearch $searchModel */
        $searchModel = new $modelClass();
        $result = [];
        foreach (News::BLOCK_TYPES as $key => $blockType){
            $searchModel->blockType = $key;
            $result[$key] = $searchModel->searchFront();
        }
        return $result;
    }

    /**
     * @param $id
     * @return News
     */
    public function findModel($id)
    {
        $model = $this->modelClass::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException();
        }

        \Yii::$app->queue->push(new NewsViewJob([]));

        return $model;
    }

}