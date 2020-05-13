<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Новости');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="panel">
    <div class="panel-body">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <?= Html::a('Создать новость', '/panel/news/create-news', [
                    'class' => 'btn btn-success',
                ]) ?>
                <hr/>
                <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'columns' => [
                        [
                            'attribute' => 'id', 'format' => 'raw',
                            'value' => function ($model) {
                                /** @var \app\modules\panel\models\News $model */
                                return $model->id;
                            },
                            'options' => [
                                'style' => 'width: 10%'
                            ]
                        ],
                        [
                            'attribute' => 'name', 'format' => 'raw',
                            'value' => function ($model) {
                                /** @var \app\modules\panel\models\News $model */
                                return $model->name;
                            },
                            'options' => [
                                'style' => 'width: 10%'
                            ]
                        ],
                        'status',
                        ['class' => 'yii\grid\ActionColumn',
                            'template'=>'{update}{delete}',
                            'buttons'=>[
                                'delete' => function ($url) {
                                    return Html::a(' <span class="glyphicon glyphicon-trash"></span>', $url, [
                                        'title' => Yii::t('yii', 'delete'),
                                    ]);
                                },
                                'update' => function ($url) {
                                    return Html::a(' <span class="glyphicon glyphicon-pencil"></span>', $url, [
                                        'title' => Yii::t('yii', 'delete'),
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
