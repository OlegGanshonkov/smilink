<?php

use yii\grid\GridView;
use \yii\widgets\Pjax;
use \app\modules\panel\models\Stats;
use \yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Статистика');
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_search-stats', compact('searchModel')) ?>

<div class="panel">
    <div class="panel-body">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <?php Pjax::begin(); ?>
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => $searchModel,
                        'columns' => [
                            [
                                'attribute' => 'item', 'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var \app\modules\panel\models\Stats $model */
                                    return Html::tag('span',
                                        $model->item, [
                                            'class' => 'label label-' . Stats::getCategoryCssStyle($model->category)
                                        ]
                                    );
                                },
                                'options' => [
                                    'style' => 'width: 4%'
                                ]
                            ],
                            [
                                'attribute' => 'category', 'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var \app\modules\panel\models\Stats $model */
                                    return Html::tag('span',
                                        Stats::getCategoryName($model->category), [
                                            'class' => 'label label-' . Stats::getCategoryCssStyle($model->category)
                                        ]
                                    );
                                },
                                'options' => [
                                    'style' => 'width: 4%'
                                ]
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
                                ]
                            ],
                            [
                                'attribute' => 't', 'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var \app\modules\panel\models\Stats $model */
                                    return Html::tag('span',
                                        isset($model->tItem) ? $model->tItem->name : '(не задано)', [
                                            'class' => 'label label-default'
                                        ]
                                    );
                                },
                                'options' => [
                                    'style' => 'width: 4%'
                                ]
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
                                ]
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
                                ]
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
                                ]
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
                                ]
                            ]
                        ],
                        'tableOptions' => [
                            'class' => 'table table-striped'
                        ]
                    ]); ?>
                <?php Pjax::end(); ?>
            </div>
        </div>
    </div>
</div>
