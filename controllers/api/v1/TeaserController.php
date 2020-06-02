<?php

namespace app\controllers\api\v1;

use app\controllers\api\BaseApiController;
use app\modules\panel\models\News;
use app\modules\panel\models\Teaser;
use app\modules\panel\models\TeaserSearch;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;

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
        ];
    }

    /**
     * @return array
     */
    public function verbs()
    {
        return [
            'index' => ['get'],
        ];
    }

    /**
     * @return ActiveDataProvider
     * @throws \Exception
     */
    protected function searchTeasers()
    {
        $modelClass = $this->modelClass;
        /** @var TeaserSearch $searchModel */
        $searchModel = new $modelClass();
        $result = [];
        $exclude = [];
        foreach (Teaser::BLOCK_TYPES as $key => $blockType){
            $searchModel->blockType = $key;
            $searchModel->exclude = $exclude;
            $result[$key] = $searchModel->searchFront();
            $exclude = array_merge($exclude, ArrayHelper::getColumn($result[$key], 'id'));
        }
        return $result;
    }

}