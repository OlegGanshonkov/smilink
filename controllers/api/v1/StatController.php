<?php

namespace app\controllers\api\v1;

use app\controllers\api\BaseApiController;
use app\modules\panel\models\News;
use app\modules\panel\models\NewsSearch;
use app\modules\panel\models\Stats;
use yii\filters\ContentNegotiator;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Class StatController
 * @package app\controllers\api\v1
 */
class StatController extends Controller
{

    /**
     * @inheritdoc
     */
    public function beforeAction($action)
    {
        $this->enableCsrfValidation = false;

        return parent::beforeAction($action);
    }

    /**
     * @inheritdoc
     * @return array
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['contentNegotiator'] = [
            'class' => ContentNegotiator::class,
            'formats' => [
                'application/json' => Response::FORMAT_JSON,
            ],
        ];

        $behaviors['verbFilter'] = [
            'class' => VerbFilter::className(),
            'actions' => $this->verbs(),
        ];

        return $behaviors;
    }

    /**
     * @return array
     */
    public function verbs()
    {
        return [
            'target' => ['post'],
        ];
    }

    public function actionTarget()
    {
        $post = json_decode(file_get_contents('php://input'), true);
        $id = ArrayHelper::getValue($post, 'id');
        $utm_source = ArrayHelper::getValue($post, 'params.utm_source');
        $target = ArrayHelper::getValue($post, 'target');
        $newsType = ArrayHelper::getValue($post, 'newsType');

        $model = News::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException();
        }

        return $model->insertStat(
            $_SERVER['REMOTE_ADDR'],
            \Yii::$app->request,
            (new \DateTime())->getTimestamp(),
            $newsType == 1 ? Stats::ITEM_CATEGORY_NEWS : Stats::ITEM_CATEGORY_FULL_NEWS,
            Stats::ACTION_CLICK,
            $utm_source,
            $target,
            $target //for partner
        );
    }

}