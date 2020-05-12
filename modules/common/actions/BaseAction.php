<?php

namespace app\modules\common\actions;

use yii\base\Action;
use yii;

/**
 * Class BaseAction
 *
 * @package app\modules\common\actions
 */
abstract class BaseAction extends Action
{
    /**
     * @var \app\models\User
     */
    protected $currentUser;

    /**
     * @var yii\web\Controller
     */
    public $controller;

    /**
     * @inheritdoc
     */
    public function init()
    {
        $this->currentUser = Yii::$app->user->identity;
        $this->controller = Yii::$app->controller;

        parent::init();
    }
}