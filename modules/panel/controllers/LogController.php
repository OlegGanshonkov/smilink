<?php

namespace app\modules\panel\controllers;

use app\modules\panel\models\log\Log;
use app\modules\panel\models\log\LogSearch;
use yii\db\Query;
use yii\db\Expression;
use yii\helpers\ArrayHelper;
use yii;

/**
 * Log controller for the `panel` module
 */
class LogController extends BaseController
{
    /**
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new LogSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $availableCategories = Yii::$app->getCache()->getOrSet(
            'system-log-categories',
            function ($cache) {
                return ArrayHelper::map(
                    (new Query)->select([
                            'category',
                            'cnt' => new Expression("COUNT(id)"),
                        ])
                        ->from(['log' => Log::tableName()])
                        ->groupBy(['category'])
                        ->orderBy([
                            'category' => SORT_ASC,
                        ])->all(),
                    'category',
                    function ($v) {
                        return $v['category'] . ' (' . $v['cnt'] . ')';
                    }
                );
            }
        );
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'availableCategories' => $availableCategories,
        ]);
    }

    /**
     * Удаление всех записей логов.
     */
    public function actionDeleteAllLogs()
    {
        set_time_limit(0);
        ignore_user_abort(true);

        Yii::$app->getDb()->createCommand()->truncateTable(Log::tableName())->execute();

        return $this->redirect([
            'index'
        ]);
    }
}
