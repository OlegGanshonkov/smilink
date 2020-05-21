<?php

use yii\grid\GridView;
use \yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Статистика');
$this->params['breadcrumbs'][] = $this->title;
?>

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
                                'attribute' => 'news', 'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var \app\modules\panel\models\Stats $model */
                                    return $model->newsItem->id;
                                },
                                'options' => [
                                    'style' => 'width: 4%'
                                ]
                            ],
                            [
                                'attribute' => 'totalViews', 'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var \app\modules\panel\models\Stats $model */
                                    return $model->totalViews;
                                },
                                'options' => [
                                    'style' => 'width: 4%'
                                ]
                            ],
                            [
                                'attribute' => 'totalUViews', 'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var \app\modules\panel\models\Stats $model */
                                    return $model->totalUViews;
                                },
                                'options' => [
                                    'style' => 'width: 4%'
                                ]
                            ],
                            [
                                'attribute' => 'totalClicks', 'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var \app\modules\panel\models\Stats $model */
                                    return $model->totalClicks;
                                },
                                'options' => [
                                    'style' => 'width: 4%'
                                ]
                            ],
                            [
                                'attribute' => 'totalUClicks', 'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var \app\modules\panel\models\Stats $model */
                                    return $model->totalUClicks;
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
