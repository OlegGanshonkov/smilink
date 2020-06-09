<?php

namespace app\controllers\api\v1;

use app\controllers\api\BaseApiController;
use app\modules\panel\models\News;
use app\modules\panel\models\NewsSearch;
use app\modules\panel\models\Stats;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\rest\ViewAction;
use yii\rest\IndexAction;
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
            'view' => ['get'],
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
        $model = $this->modelClass::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException();
        }

        $this->addExtCode($model);

        $model->insertStat(
            $_SERVER['REMOTE_ADDR'],
            \Yii::$app->request,
            (new \DateTime())->getTimestamp(),
            Stats::ITEM_CATEGORY_FULL_NEWS,
            Stats::ACTION_VIEW
            //'utmTest'
        );

        return $model;
    }

    public function actionStat()
    {
        $post = json_decode(file_get_contents('php://input'), true);
        $id = ArrayHelper::getValue($post, 'id');

        $model = $this->modelClass::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException();
        }

        return $model->insertStat(
            $_SERVER['REMOTE_ADDR'],
            \Yii::$app->request,
            (new \DateTime())->getTimestamp(),
            Stats::ITEM_CATEGORY_FULL_NEWS,
            Stats::ACTION_CLICK
            //'utmTest'
        );
    }

    /**
     * @param $model
     */
    public function addExtCode($model)
    {
        $code = '<div style="padding: 10px 0px;"><div id="M584751ScriptRootC918257"></div></div>';
        preg_match_all("#<p>(.*)</p>#", $model->content, $matches);
        if ($matches){
            $p = count(ArrayHelper::getValue($matches, '0'));
            $num = round($p / 2);
            $newP = ArrayHelper::getValue($matches[0], $num - 1);
            $model->content = str_replace($newP, $newP . $code, $model->content);
        }
    }

}