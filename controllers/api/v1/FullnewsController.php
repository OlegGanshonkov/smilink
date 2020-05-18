<?php

namespace app\controllers\api\v1;

use app\controllers\api\BaseApiController;
use app\modules\panel\models\NewsSearch;
use Yii;
use yii\data\ActiveDataProvider;
use yii\rest\ViewAction;
use yii\rest\IndexAction;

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
                'modelClass' => $this->modelClass,
            ],
        ];
    }

}