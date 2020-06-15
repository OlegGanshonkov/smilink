<?php

namespace app\controllers\api\v1;

use app\controllers\api\BaseApiController;
use app\modules\panel\models\News;
use app\modules\panel\models\NewsSearch;
use app\modules\panel\models\Stats;
use yii\helpers\ArrayHelper;
use yii\rest\ViewAction;
use yii\rest\IndexAction;
use yii\web\NotFoundHttpException;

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
    public function verbs()
    {
        return [
            'index' => ['get'],
            'view' => ['get'],
            'stat' => ['post'],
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
        $insertIds = [];
        foreach (News::BLOCK_TYPES as $key => $blockType) {
            $searchModel->blockType = $key;
            $result[$key] = $searchModel->searchFront();
            // $insertIds = array_merge($insertIds, ArrayHelper::getColumn($result[$key], 'id'));
        }

        /*
        $searchModel->setInsertIds($insertIds);
        $searchModel->insertStat(
            $_SERVER['REMOTE_ADDR'],
            \Yii::$app->request,
            (new \DateTime())->getTimestamp(),
            Stats::ITEM_CATEGORY_NEWS,
            Stats::ACTION_VIEW
        );
        */

        return $result;
    }

    /**
     * @param $id
     * @return News
     * @throws NotFoundHttpException
     */
    public function findModel($id)
    {
        $model = $this->modelClass::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException();
        }

        $utm_source = \Yii::$app->request->get('utm_source');
        $target = \Yii::$app->request->get('target');

        $model->insertStat(
            $_SERVER['REMOTE_ADDR'],
            \Yii::$app->request,
            (new \DateTime())->getTimestamp(),
            Stats::ITEM_CATEGORY_NEWS,
            Stats::ACTION_VIEW,
            $utm_source,
            $target
        );

        return $model;
    }

    public function actionStat()
    {
        $post = json_decode(file_get_contents('php://input'), true);
        $id = ArrayHelper::getValue($post, 'id');
        $utm_source = ArrayHelper::getValue($post, 'params.utm_source');
        $target = ArrayHelper::getValue($post, 'params.target');

        $model = $this->modelClass::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException();
        }

        return $model->insertStat(
            $_SERVER['REMOTE_ADDR'],
            \Yii::$app->request,
            (new \DateTime())->getTimestamp(),
            Stats::ITEM_CATEGORY_NEWS,
            Stats::ACTION_CLICK,
            $utm_source,
            $target
        );
    }

}