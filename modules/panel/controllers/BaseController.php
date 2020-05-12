<?php

namespace app\modules\panel\controllers;

use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use app\models\User;

/**
 * Class BaseController
 *
 * @package app\modules\admin\controllers
 */
class BaseController extends \yii\web\Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return ArrayHelper::merge(
            parent::behaviors(),
            [
                'access' => [
                    'class' => AccessControl::class,
                    'rules' => [
                        'rules' => [
                            'allow' => true,
                            'roles' => [
                                User::RBAC_ROLE_ROOT,
                            ],
                        ],
                    ],
                ],
            ]
        );
    }
}