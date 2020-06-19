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
        return
            $this->view('index',
                new StatsSearch(),
                StatsSearch::SCENARIO_DEFAULT
            );
    }

    /**
     * Lists all Stats models (Source).
     * @return mixed
     */
    public function actionSource()
    {
        return
            $this->view('source/index',
                 new StatsSearch(),
                StatsSearch::SCENARIO_SEARCH_SOURCE
            );
    }

    /**
     * Lists all Stats models (Date).
     * @return mixed
     */
    public function actionDate()
    {
        return
            $this->view('date/index',
                 new StatsSearch(),
                StatsSearch::SCENARIO_SEARCH_DATE
            );
    }

    /**
     * Lists all Stats models (Partners).
     * @return mixed
     */
    public function actionPartners()
    {
        return
            $this->view('partners/index',
                 new StatsSearch(),
                StatsSearch::SCENARIO_SEARCH_PARTNER
            );
    }

    /**
     * Lists all Stats models (Targets).
     * @return mixed
     */
    public function actionTargets()
    {
        return
            $this->view('targets/index',
                 new StatsSearch(),
                StatsSearch::SCENARIO_SEARCH_TARGETS
            );
    }

    /**
     * Lists all Stats models (Targets).
     * @return mixed
     */
    public function actionCategory()
    {
        return
            $this->view('category/index',
                 new StatsSearch(),
                StatsSearch::SCENARIO_SEARCH_CATEGORY
            );
    }

    /**
     * Lists all Stats models (Targets).
     * @return mixed
     */
    public function actionItems()
    {
        return
            $this->view('items/index',
                 new StatsSearch(),
                StatsSearch::SCENARIO_SEARCH_ITEMS
            );
    }

    /**
     * @param $view
     * @param StatsSearch $searchModel
     * @param $scenario
     * @return string
     */
    public function view($view, $searchModel, $scenario)
    {
        $searchModel->setScenario($scenario);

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
            $total += $item[$attr];
        }
        return $total ? $total : 0;
    }
}