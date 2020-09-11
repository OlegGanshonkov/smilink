<?php

namespace app\controllers\api\v1;

use Yii;
use app\controllers\api\BaseApiController;
use app\modules\panel\models\News;
use app\modules\panel\models\NewsSearch;
use app\modules\panel\models\Stats;
use app\modules\panel\models\Teaser;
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
                    return array_merge(
                        $this->findModel($id)->toArray(), [
                            'countsTeaser' => Teaser::find()->count()
                        ]
                    );
                },
                'modelClass' => News::class
            ],
            'search' => [
                'class' => IndexAction::class,
                'modelClass' => $this->modelClass,
                'prepareDataProvider' => function () {
                    return $this->prepareDataSearch();
                }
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
            'search' => ['get'],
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
        $exclude = [];
        $page = \Yii::$app->request->get('page');
        $blockType = \Yii::$app->request->get('blockType');

        if ($page && $blockType) {
            $searchModel->blockType = $blockType;
            $searchModel->page = $page;
            $result = $searchModel->searchFront();
            $count = $searchModel->searchFront(true) - 3;
        } else {
            foreach (News::BLOCK_TYPES as $key => $blockType) {
                $searchModel->blockType = $key;
                $searchModel->exclude = $exclude;
                $result[$key] = $searchModel->searchFront();
                $exclude = array_merge($exclude, ArrayHelper::getColumn($result[$key], 'id'));
            }
        }

        return [
            'news' => $result,
            'countNews' => isset($count) ? $count : 0
        ];
    }

    /**
     * @return array
     */
    protected function prepareDataSearch()
    {
        $modelClass = $this->modelClass;
        /** @var NewsSearch $searchModel */
        $searchModel = new $modelClass();

        $searchValue = Yii::$app->request->get('search');
        $searchModel->searchValue = $searchValue;

        $result = $searchModel->searchFrontSearch(Yii::$app->request->queryParams);

        return $result->models;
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

        $model->insertStat(
            $_SERVER['REMOTE_ADDR'],
            \Yii::$app->request,
            (new \DateTime())->getTimestamp(),
            Stats::ITEM_CATEGORY_NEWS,
            Stats::ACTION_VIEW,
            $utm_source
        );

        return $model;
    }

    public function actionStat()
    {
        $post = json_decode(file_get_contents('php://input'), true);
        $id = ArrayHelper::getValue($post, 'id');
        $utm_source = ArrayHelper::getValue($post, 'params.utm_source');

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
            $utm_source
        );
    }

    /**
     * Сохраняем в стату инфу о просмотре тизеров по ids
     * @return mixed
     * @throws NotFoundHttpException
     */
    public function actionStatTeasers()
    {
        $post = json_decode(file_get_contents('php://input'), true);
        $id = ArrayHelper::getValue($post, 'id');
        $insertIds = ArrayHelper::getValue($post, 'ids');
        $utm_source = ArrayHelper::getValue($post, 'params.utm_source');

        /** @var News $model */
        $model = $this->modelClass::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException();
        }

        $model->setInsertIds($insertIds);
        return $model->insertStat(
            $_SERVER['REMOTE_ADDR'],
            \Yii::$app->request,
            (new \DateTime())->getTimestamp(),
            Stats::ITEM_CATEGORY_TEASER,
            Stats::ACTION_VIEW,
            $utm_source
        );
    }

}