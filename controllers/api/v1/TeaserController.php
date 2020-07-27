<?php

namespace app\controllers\api\v1;

use app\components\helpers\ParamsHelper;
use app\controllers\api\BaseApiController;
use app\modules\panel\models\Teaser;
use app\modules\panel\models\TeaserSearch;
use Yii;
use yii\helpers\ArrayHelper;
use app\modules\panel\models\Stats;
use yii\web\NotFoundHttpException;
use app\modules\panel\models\News;

/**
 * Class TeaserController
 * @package app\controllers\api\v1
 */
class TeaserController extends BaseApiController
{
    /**
     * @var string
     */
    public $modelClass = TeaserSearch::class;

    /**
     * @inheritdoc
     */
    public function actions()
    {
        return [
            'index' => [
                'class' => 'yii\rest\IndexAction',
                'modelClass' => $this->modelClass,
                'prepareDataProvider' => function () {
                    return $this->searchTeasers();
                }
            ],
            'amp' => [
                'class' => 'yii\rest\IndexAction',
                'modelClass' => $this->modelClass,
                'prepareDataProvider' => function () {
                    return $this->searchAmpTeasers();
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
            'amp' => ['get'],
            'stat' => ['post'],
        ];
    }

    /**
     * @param bool $hideExternalTeaser
     * @return array
     */
    protected function searchTeasers($hideExternalTeaser = false)
    {
        $modelClass = $this->modelClass;
        /** @var TeaserSearch $searchModel */
        $searchModel = new $modelClass();
        $result = [];
        $exclude = [];
        $insertIds = [];
        $excludeBlock = \Yii::$app->request->get('excludeBlock');
        $excludeBlock = $excludeBlock ? explode(',', $excludeBlock) : null;
        $utm_source = \Yii::$app->request->get('utm_source');
        $offset = \Yii::$app->request->get('offset');
        $isMobile = \Yii::$app->request->get('isMobile');

        // Тестовый тизер в первой позиции
        $testTeaser = $searchModel->searchFrontTest();
        if ($testTeaser) {
            $exclude = array_merge($exclude, [$testTeaser->id]);
            $result[Teaser::BLOCK_TYPE_LEFT] = [$testTeaser];
            $searchModel->hasTest = true;
        }

        if($isMobile){
            $searchModel->blockType = Teaser::BLOCK_TYPE_TOP_MOBILE;
            $searchModel->exclude = $exclude;
            $result[Teaser::BLOCK_TYPE_TOP_MOBILE] = $searchModel->searchFront();
        }

        foreach (Teaser::BLOCK_TYPES as $key => $blockType) {
            if ($excludeBlock && in_array($key, $excludeBlock)) {
                continue;
            }

            $searchModel->blockType = $key;
            $searchModel->exclude = $exclude;

            if ($utm_source && isset(News::HIDE_EXT[$utm_source])) {
                $result[$key] =
                    isset($result[$key]) ? array_merge($result[$key], $searchModel->searchFront(true, $offset)) :
                        $searchModel->searchFront(true, $offset);
                $hideExternalTeaser = true;
            } else {
                $result[$key] =
                    isset($result[$key]) ? array_merge($result[$key], $searchModel->searchFront()) :
                        $searchModel->searchFront();
            }

            $exclude = array_merge($exclude, ArrayHelper::getColumn($result[$key], 'id'));
        }

        $result['hideExternalTeaser'] = $hideExternalTeaser;

        return $result;
    }

    /**
     * @return mixed
     * @throws NotFoundHttpException
     */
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
            Stats::ITEM_CATEGORY_TEASER,
            Stats::ACTION_CLICK,
            $utm_source
        );
    }


    /**
     * @return array
     */
    protected function searchAmpTeasers()
    {
        /** @var TeaserSearch $searchModel */
        $searchModel = new $this->modelClass();
        $offset = \Yii::$app->request->get('offset');
        $searchModel->blockType = Teaser::BLOCK_TYPE_AMP;
        return $searchModel->searchFront(false, $offset);
    }
}