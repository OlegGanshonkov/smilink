<?php

namespace app\controllers\api\v1;

use app\components\helpers\ParamsHelper;
use app\controllers\api\BaseApiController;
use app\modules\panel\models\News;
use app\modules\panel\models\NewsSearch;
use app\modules\panel\models\Stats;
use app\modules\panel\models\Teaser;
use yii\helpers\ArrayHelper;
use yii\rest\IndexAction;
use yii\rest\ViewAction;
use yii\web\NotFoundHttpException;

/**
 * Class FullnewsController
 * @package app\controllers\api\v1
 */
class FullnewsController extends BaseApiController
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
            'amp-view' => [
                'class' => ViewAction::class,
                'findModel' => function ($id) {
                    return array_merge(
                        $this->findAmpModel($id)->toArray(), [
                            'countsTeaser' => Teaser::find()->count()
                        ]
                    );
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
            'view' => ['get'],
            'amp-view' => ['get'],
            'stat' => ['post'],
        ];
    }

    /**
     * @param $id
     * @return News
     * @throws NotFoundHttpException
     */
    public function findModel($id)
    {
        /** @var News $model */
        $model = $this->modelClass::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException();
        }
        $utm_source = \Yii::$app->request->get('utm_source');
        $target = \Yii::$app->request->get('target');
        $utm_source = \Yii::$app->request->get('utm_source');

        $utm_flag = false;
        if ($params = json_decode(ParamsHelper::getParam('teaser_match_to_source'))) {
            if ($utm_source && isset($params->$utm_source)) {
                $utm_flag = true;
            }
        }

        if ($utm_flag === false) {
            $this->addExtCode($model);
            $model->hasExtCode = true;
        }

        $model->insertStat(
            $_SERVER['REMOTE_ADDR'],
            \Yii::$app->request,
            (new \DateTime())->getTimestamp(),
            Stats::ITEM_CATEGORY_FULL_NEWS,
            Stats::ACTION_VIEW,
            $utm_source,
            $target,
            $target //for partner
        );

        return $model;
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
        $target = ArrayHelper::getValue($post, 'params.target');

        $model = $this->modelClass::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException();
        }

        return $model->insertStat(
            $_SERVER['REMOTE_ADDR'],
            \Yii::$app->request,
            (new \DateTime())->getTimestamp(),
            Stats::ITEM_CATEGORY_FULL_NEWS,
            Stats::ACTION_CLICK,
            $utm_source,
            $target,
            $target //for partner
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

    /**
     * @param $model
     */
    public function addExtCode($model)
    {
        $code = '<div style="padding: 10px 0px;">
                <div id="unit_95814"><a href="http://smi2.ru/" >Новости СМИ2</a></div>
            </div>';
        preg_match_all("#<p>(.*)</p>#", $model->content, $matches);
        if ($matches) {
            $p = count(ArrayHelper::getValue($matches, '0'));
            $num = round($p / 2);
            $newP = ArrayHelper::getValue($matches[0], $num - 1);
            $model->content = $model->str_replace_once($newP, $newP . $code, $model->content);
        }
    }

    /**
     * @param $id
     * @return News
     * @throws NotFoundHttpException
     */
    public function findAmpModel($id)
    {
        /** @var News $model */
        $model = $this->modelClass::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException();
        }
        $utm_source = \Yii::$app->request->get('utm_source');
        $target = \Yii::$app->request->get('target');

        $model->setCode('
            <amp-ad type="smi2"
                width="auto"
                height="330"
                layout="fixed-height"
                data-blockid="95796">
            </amp-ad>');
        $model->addCodeInText();

        $model->insertStat(
            $_SERVER['REMOTE_ADDR'],
            \Yii::$app->request,
            (new \DateTime())->getTimestamp(),
            Stats::ITEM_CATEGORY_FULL_NEWS,
            Stats::ACTION_VIEW,
            $utm_source,
            $target,
            $target //for partner
        );


        return $model;
    }

}