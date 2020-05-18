<?php

namespace app\controllers\api\v1;

use app\controllers\api\BaseApiController;
use app\modules\panel\models\Teaser;
use app\modules\panel\models\TeaserSearch;
use Yii;
use yii\data\ActiveDataProvider;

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
            'index' => ['GET'],
        ];
    }

    /**
     * @return ActiveDataProvider
     * @throws \Exception
     */
    protected function searchTeasers()
    {
        $modelClass = $this->modelClass;
        /** @var TeaserSearch $model */
        $model = new $modelClass();
        return $model->searchFront($this->queryParams);
    }

}