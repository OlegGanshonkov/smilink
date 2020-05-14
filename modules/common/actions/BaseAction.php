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
     * @inheritdoc
     */
    public function init()
    {
        $this->currentUser = Yii::$app->user->identity;

        parent::init();
    }
}