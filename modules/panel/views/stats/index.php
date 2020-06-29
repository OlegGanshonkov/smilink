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
                                        $searchModel->scenario == StatsSearch::SCENARIO_SEARCH_DATE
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
                                        $searchModel->category
                                            ? true : false
                                ],
                                [
                                    'attribute' => 'utmSource', 'format' => 'raw',
                                    'value' => function ($model) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            isset($model->utmSourceItem) ? $model->utmSourceItem->name : '(не задано)', [
                                                'class' => 'label label-default'
                                            ]
                                        );
                                    },
                                    'options' => [
                                        'style' => 'width: 4%'
                                    ],
                                    'visible' =>
                                        $searchModel->scenario == StatsSearch::SCENARIO_SEARCH_SOURCE ||
                                        $searchModel->scenario == StatsSearch::SCENARIO_SEARCH_DATE
                                            ? true : false
                                ],
                                [
                                    'attribute' => 'target', 'format' => 'raw',
                                    'value' => function ($model) use ($searchModel) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            isset($model->targetItem) ? $model->targetItem->name : '(не задано)', [
                                                'class' => 'label label-default'
                                            ]
                                        );
                                    },
                                    'options' => [
                                        'style' => 'width: 4%'
                                    ],
                                    'visible' =>
                                        $searchModel->scenario == StatsSearch::SCENARIO_SEARCH_TARGETS ||
                                        $searchModel->scenario == StatsSearch::SCENARIO_SEARCH_DATE
                                            ? true : false
                                ],
                                [
                                    'attribute' => 'partner', 'format' => 'raw',
                                    'value' => function ($model) use ($searchModel) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            isset($model->partnerItem) ? $model->partnerItem->name : '(не задано)', [
                                                'class' => 'label label-default'
                                            ]
                                        );
                                    },
                                    'options' => [
                                        'style' => 'width: 4%'
                                    ],
                                    'visible' =>
                                        $searchModel->scenario == StatsSearch::SCENARIO_SEARCH_PARTNER ||
                                        $searchModel->scenario == StatsSearch::SCENARIO_SEARCH_DATE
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
                                        $searchModel->scenario != StatsSearch::SCENARIO_SEARCH_DATE ? true : false,
                                ],
                                [
                                    'attribute' => 'view', 'format' => 'raw',
                                    'value' => function ($model) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            $model->view, [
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
                                            'data-attr' => 'view'
                                        ]
                                    ),
                                    'filter'=> false,
                                ],
                                [
                                    'attribute' => 'uniqueView', 'format' => 'raw',
                                    'value' => function ($model) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            $model->uniqueView, [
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
                                            'data-attr' => 'uniqueView'
                                        ]
                                    ),
                                    'filter'=> false,
                                ],
                                [
                                    'attribute' => 'click', 'format' => 'raw',
                                    'value' => function ($model) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            $model->click, [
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
                                            'data-attr' => 'click'
                                        ]
                                    ),
                                    'filter'=> false,
                                ],
                                [
                                    'attribute' => 'uniqueClick', 'format' => 'raw',
                                    'value' => function ($model) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            $model->uniqueClick, [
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
                                            'data-attr' => 'uniqueClick'
                                        ]
                                    ),
                                    'filter'=> false,
                                ],
                                [
                                    'attribute' => 'ctr', 'format' => 'raw',
                                    'value' => function ($model) {
                                        /** @var \app\modules\panel\models\Stats $model */
                                        return Html::tag('span',
                                            number_format($model->ctr , 2, ',', ' ') . ' %', [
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
                                            'data-attr' => 'ctr'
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
                                        $searchModel->scenario == StatsSearch::SCENARIO_SEARCH_DATE ? true : false,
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
