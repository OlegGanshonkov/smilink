<?php

use app\modules\panel\models\Company;
use app\modules\panel\models\Teaser;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $searchModel app\modules\panel\models\TeaserSearch */

$this->title = Yii::t('app', 'Тизеры');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="panel">
    <div class="panel-body">
        <h4><?= $this->title; ?></h4>
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <?= Html::a('Создать тизер', '/panel/teaser/create', [
                    'class' => 'btn btn-success',
                ]) ?>
                <hr/>
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'columns' => [
                        [
                            'attribute' => 'id', 'format' => 'raw',
                            'filter' => false,
                            'value' => function ($model) {
                                /** @var Teaser $model */
                                return $model->id;
                            },
                            'options' => [
                                'style' => 'width: 10%'
                            ]
                        ],
                        [
                            'attribute' => 'name', 'format' => 'raw',
                            'value' => function ($model) {
                                /** @var Teaser $model */
                                return $model->name;
                            },
                        ],
                        [
                            'attribute' => 'status', 'format' => 'raw',
                            'filter' => Teaser::STATUSES,
                            'value' => function ($model) {
                                /** @var Teaser $model */
                                return Teaser::STATUSES[$model->status];
                            },
                        ],
                        [
                            'header' => 'Показы', 'format' => 'raw',
                            'value' => function ($model) {
                                return 0;
                            },
                        ],
                        [
                            'header' => 'Уник. показы', 'format' => 'raw',
                            'value' => function ($model) {
                                return 0;
                            },
                        ],
                        [
                            'header' => 'Клики', 'format' => 'raw',
                            'value' => function ($model) {
                                return 0;
                            },
                        ],
                        [
                            'header' => 'Уник. клики', 'format' => 'raw',
                            'value' => function ($model) {
                                return 0;
                            },
                        ],
                        [
                            'header' => 'CTR', 'format' => 'raw',
                            'value' => function ($model) {
                                return 0;
                            },
                        ],
                        ['class' => 'yii\grid\ActionColumn',
                            'template' => '{update}{delete}',
                            'buttons' => [
                                'delete' => function ($url) {
                                    return Html::a(' <span class="glyphicon glyphicon-trash"></span>', $url, [
                                        'title' => Yii::t('yii', 'delete'),
                                        'data' => [
                                            'confirm' => 'Вы уверены что хотите удалить тизер?',
                                            'method' => 'post',
                                        ],
                                    ]);
                                },
                                'update' => function ($url) {
                                    return Html::a(' <span class="glyphicon glyphicon-pencil"></span>', $url, [
                                        'title' => Yii::t('yii', 'update'),
                                    ]);
                                }
                            ]
                        ],
                    ],
                    'tableOptions' => [
                        'class' => 'table table-striped'
                    ]
                ]); ?>
            </div>
        </div>
    </div>
</div>
