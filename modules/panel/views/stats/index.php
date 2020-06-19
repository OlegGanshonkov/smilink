<?php

use yii\grid\GridView;
use \yii\widgets\Pjax;
use \app\modules\panel\models\Stats;
use \yii\helpers\Html;
use \app\modules\panel\models\StatsSearch;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $searchModel StatsSearch */

$this->title = Yii::t('app', 'Статистика');
$this->params['breadcrumbs'][] = $this->title;
?>
<?php $this->registerJs(<<<JS
    let updateStatTotal = function() {
        $.each($('.stat-search'), (attribute, data) => {
            $.post(window.location.href, {'attr': $(data).attr('data-attr'), 'total': true}).done((result) => {
                $(data).html(result)
            })
        });
    }
    $(document).ready(function() {
        $(document).on('pjax:success', function() {
            updateStatTotal();
        });
        updateStatTotal();
    })
JS
) ?>

<?php Pjax::begin(); ?>
    <?= $this->render('_search-stats', compact('searchModel')) ?>
    <div class="panel">
        <div class="panel-body">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 app-stats">
                        <?= GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
                            'showFooter' => true,
                            'columns' => [
                                [
                                    'attribute' => 'item', 'format' => 'raw',
                                    'value' => function ($model) use ($searchModel) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        if ($searchModel->scenario == StatsSearch::SCENARIO_SEARCH_ITEMS) {
                                            return Html::tag('span',
                                                $model->recordItem->name, [
                                                    'class' => 'label label-default'
                                                ]
                                            );
                                        } else {
                                            return Html::tag('span',
                                                $model->item, [
                                                    'class' => 'label label-' . Stats::getCategoryCssStyle($model->category)
                                                ]
                                            );
                                        }
                                    },
                                    'options' => [
                                        'style' => 'width: 4%'
                                    ],
                                    'footer' => Html::tag(
                                        'strong',
                                        'Итого',
                                        [
                                            'class' => 'label label-default',
                                        ]
                                    ),
                                    'visible' =>
                                        $searchModel->scenario == StatsSearch::SCENARIO_SEARCH_ITEMS ||
                                        $searchModel->scenario == StatsSearch::SCENARIO_DEFAULT
                                            ? true : false
                                ],
                                [
                                    'attribute' => 'category', 'format' => 'raw',
                                    'value' => function ($model) use ($searchModel) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            Stats::getCategoryName($model->category), [
                                                'class' => 'label label-' . Stats::getCategoryCssStyle($model->category)
                                            ]
                                        );
                                    },
                                    'options' => [
                                        'style' => 'width: 4%'
                                    ],
                                    'visible' =>
                                        $searchModel->scenario == StatsSearch::SCENARIO_SEARCH_CATEGORY ||
                                        $searchModel->scenario == StatsSearch::SCENARIO_DEFAULT
                                            ? true : false
                                ],
                                [
                                    'attribute' => 'us', 'format' => 'raw',
                                    'value' => function ($model) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            isset($model->usItem) ? $model->usItem->name : '(не задано)', [
                                                'class' => 'label label-default'
                                            ]
                                        );
                                    },
                                    'options' => [
                                        'style' => 'width: 4%'
                                    ],
                                    'visible' =>
                                        $searchModel->scenario == StatsSearch::SCENARIO_SEARCH_SOURCE ||
                                        $searchModel->scenario == StatsSearch::SCENARIO_DEFAULT
                                            ? true : false
                                ],
                                [
                                    'attribute' => 't', 'format' => 'raw',
                                    'value' => function ($model) use ($searchModel) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            isset($model->tItem) ? $model->tItem->name : '(не задано)', [
                                                'class' => 'label label-default'
                                            ]
                                        );
                                    },
                                    'options' => [
                                        'style' => 'width: 4%'
                                    ],
                                    'visible' =>
                                        $searchModel->scenario == StatsSearch::SCENARIO_SEARCH_TARGETS ||
                                        $searchModel->scenario == StatsSearch::SCENARIO_DEFAULT
                                            ? true : false
                                ],
                                [
                                    'attribute' => 'p', 'format' => 'raw',
                                    'value' => function ($model) use ($searchModel) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            isset($model->pItem) ? $model->pItem->name : '(не задано)', [
                                                'class' => 'label label-default'
                                            ]
                                        );
                                    },
                                    'options' => [
                                        'style' => 'width: 4%'
                                    ],
                                    'visible' =>
                                        $searchModel->scenario == StatsSearch::SCENARIO_SEARCH_PARTNER ||
                                        $searchModel->scenario == StatsSearch::SCENARIO_DEFAULT
                                            ? true : false
                                ],
                                [
                                    'attribute' => 'date', 'format' => 'raw',
                                    'value' => function ($model) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            $model->date, [
                                                'class' => 'label label-default'
                                            ]
                                        );
                                    },
                                    'options' => [
                                        'style' => 'width: 4%'
                                    ],
                                    'visible' =>
                                        $searchModel->scenario == StatsSearch::SCENARIO_SEARCH_DATE ? true : false,
                                ],
                                [
                                    'attribute' => 'totalV', 'format' => 'raw',
                                    'value' => function ($model) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            $model->v, [
                                                'class' => 'label label-default'
                                            ]
                                        );
                                    },
                                    'options' => [
                                        'style' => 'width: 4%'
                                    ],
                                    'footer' => Html::tag(
                                        'span', '', [
                                            'class' => 'label label-success stat-search',
                                            'data-attr' => 'v'
                                        ]
                                    ),
                                ],
                                [
                                    'attribute' => 'totalUV', 'format' => 'raw',
                                    'value' => function ($model) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            $model->uv, [
                                                'class' => 'label label-default'
                                            ]
                                        );
                                    },
                                    'options' => [
                                        'style' => 'width: 4%'
                                    ],
                                    'footer' => Html::tag(
                                        'span', '', [
                                            'class' => 'label label-success stat-search',
                                            'data-attr' => 'uv'
                                        ]
                                    ),
                                ],
                                [
                                    'attribute' => 'totalC', 'format' => 'raw',
                                    'value' => function ($model) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            $model->c, [
                                                'class' => 'label label-default'
                                            ]
                                        );
                                    },
                                    'options' => [
                                        'style' => 'width: 4%'
                                    ],
                                    'footer' => Html::tag(
                                        'span', '', [
                                            'class' => 'label label-success stat-search',
                                            'data-attr' => 'c'
                                        ]
                                    ),
                                ],
                                [
                                    'attribute' => 'totalUC', 'format' => 'raw',
                                    'value' => function ($model) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            $model->uc, [
                                                'class' => 'label label-default'
                                            ]
                                        );
                                    },
                                    'options' => [
                                        'style' => 'width: 4%'
                                    ],
                                    'footer' => Html::tag(
                                        'span', '', [
                                            'class' => 'label label-success stat-search',
                                            'data-attr' => 'uc'
                                        ]
                                    ),
                                ],
                                [
                                    'attribute' => 'date', 'format' => 'raw',
                                    'value' => function ($model) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            $model->date, [
                                                'class' => 'label label-default'
                                            ]
                                        );
                                    },
                                    'options' => [
                                        'style' => 'width: 4%'
                                    ],
                                    'visible' =>
                                        $searchModel->scenario != StatsSearch::SCENARIO_SEARCH_DATE ? true : false,
                                ]
                            ],
                            'tableOptions' => [
                                'class' => 'table table-striped'
                            ]
                        ]); ?>
                </div>
            </div>
        </div>
    </div>
<?php Pjax::end(); ?>
