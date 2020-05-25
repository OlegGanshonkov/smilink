<?php

namespace app\commands;

use app\modules\panel\models\Stats;
use yii\console\Controller;

/**
 * Class UpdateStatController
 *
 * @package app\commands\
 */
class UpdateStatController extends Controller
{
    /**
     * @param int $limit
     * @return bool
     */
    public function actionIndex($limit = 5000)
    {
        return (new Stats())->setUnique($limit);
    }
}