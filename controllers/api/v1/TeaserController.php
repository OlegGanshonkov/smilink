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

        // Тестовый тизер в первой позиции
        $testTeaser = $searchModel->searchFrontTest();
        if ($testTeaser) {
            $exclude = array_merge($exclude, [$testTeaser->id]);
            $result[Teaser::BLOCK_TYPE_LEFT] = [$testTeaser];
            $searchModel->hasTest = true;
        }

        foreach (Teaser::BLOCK_TYPES as $key => $blockType) {
            if ($excludeBlock && in_array($key, $excludeBlock)) {
                continue;
            }

            $searchModel->blockType = $key;
            $searchModel->exclude = $exclude;

            /**
             * Если в конфиге `teaser_match_to_source` имеется совпадение по источнику,
             * то согласно значению (значение -> компания) выбераем нужную компанию. Так же исключаем все внешние тизеры,
             * за это отвечает $hideExternalTeaser
             */
            if ($params = json_decode(ParamsHelper::getParam('teaser_match_to_source'))) {
                if ($utm_source && isset($params->$utm_source)) {
                    $result[$key] =
                        isset($result[$key]) ? array_merge($result[$key], $searchModel->searchFront($params->$utm_source)) :
                            $searchModel->searchFront($params->$utm_source, $offset);
                    $hideExternalTeaser = true;
                } else {
                    $result[$key] =
                        isset($result[$key]) ? array_merge($result[$key], $searchModel->searchFront()) :
                            $searchModel->searchFront();
                }
            } else {
                $result[$key] =
                    isset($result[$key]) ? array_merge($result[$key], $searchModel->searchFront()) :
                        $searchModel->searchFront();
            }

            $insertIds = array_merge($insertIds, ArrayHelper::getColumn($result[$key], 'id'));
            $exclude = array_merge($exclude, ArrayHelper::getColumn($result[$key], 'id'));
        }

        $result['hideExternalTeaser'] = $hideExternalTeaser;

        $searchModel->setInsertIds($insertIds);
        $searchModel->insertStat(
            $_SERVER['REMOTE_ADDR'],
            \Yii::$app->request,
            (new \DateTime())->getTimestamp(),
            Stats::ITEM_CATEGORY_TEASER,
            Stats::ACTION_VIEW,
            $utm_source
        );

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