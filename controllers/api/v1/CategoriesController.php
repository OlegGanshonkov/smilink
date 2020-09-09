<?php

namespace app\controllers\api\v1;

use app\controllers\api\BaseApiController;
use app\modules\panel\models\News;
use app\modules\panel\models\NewsSearch;
use app\modules\panel\models\NewsCategory;
use yii\rest\ViewAction;
use yii\rest\IndexAction;
use yii\web\NotFoundHttpException;

/**
 * Class CategoriesController
 * @package app\controllers\api\v1
 */
class CategoriesController extends BaseApiController
{
    /**
     * @var string
     */
    public $modelClass = NewsCategory::class;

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
                'modelClass' => $this->modelClass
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
        ];
    }

    /**
     * @param $id
     * @return array
     * @throws NotFoundHttpException
     */
    public function findModel($id)
    {
        $model = $this->modelClass::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException();
        }
        $page = \Yii::$app->request->get('page');
        $blockType = \Yii::$app->request->get('blockType');

        $searchModel = new NewsSearch();
        $searchModel->category = $id;
        $news = [];
        if ($page && $blockType){
            $searchModel->blockType = $blockType;
            $searchModel->page = $page;
            $news = $searchModel->searchFront();
            $count = $searchModel->searchFront(true);
        } else {
            foreach ([News::BLOCK_TYPE_TOP, News::BLOCK_TYPE_LAST] as $item) {
                $searchModel->blockType = $item;
                $news[$item] = $searchModel->searchFront();
            }
        }

        return [
            'category' => $model,
            'news' => $news,
            'countNews' => isset($count) ? $count : 0
        ];
    }

}