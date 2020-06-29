<?php

namespace app\modules\panel\controllers;

use app\modules\panel\models\StatsSearch;
use yii;

/**
 * Stats controller for the `panel` module
 */
class StatsController extends BaseController
{
    /**
     * Lists all Stats models.
     * @return mixed
     */
    public function actionIndex()
    {
        return $this->view('index', new StatsSearch());
    }

    /**
     * @param $view
     * @param StatsSearch $searchModel
     * @return string
     */
    public function view($view, $searchModel)
    {
        if ($dataProvider = $searchModel->search(Yii::$app->request->queryParams)) {
            if (Yii::$app->request->post('total')) {
                return $this->getTotal(
                    $dataProvider, Yii::$app->request->post('attr')
                );
            } else {
                return $this->render($view, compact(
                    'dataProvider',
                    'searchModel'
                ));
            }
        }
    }

    /**
     * @param yii\data\ActiveDataProvider $dataProvider
     * @param $attr
     * @param int $total
     * @return int
     */
    public function getTotal($dataProvider, $attr, $total = 0)
    {
        $dataProvider->setPagination(false);

        foreach ($dataProvider->models as $item) {
                $total += $item[$attr] . ' %';
        }
        if ($attr == 'ctr') {
            return implode('', [
                number_format($total ? $total : 0, 2), ' %'
            ]);
        } else {
            return number_format($total ? $total : 0, 0);
        }
    }
}