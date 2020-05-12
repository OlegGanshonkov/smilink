<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\DishSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Пользователи');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="panel">
    <div class="panel-body">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <?= Html::a('Создать пользователя', '/panel/default/create-user', [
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
                                /** @var \app\models\User $model */
                                return $model->id;
                            },
                            'options' => [
                                'style' => 'width: 10%'
                            ]
                        ],
                        [
                            'attribute' => 'username', 'format' => 'raw',
                            'value' => function ($model) {
                                /** @var \app\models\User $model */
                                return $model->username;
                            },
                            'options' => [
                                'style' => 'width: 10%'
                            ]
                        ],
                        [
                            'attribute' => 'email', 'format' => 'raw',
                            'value' => function ($model) {
                                /** @var \app\models\User $model */
                                return $model->email;
                            },
                            'options' => [
                                'style' => 'width: 10%'
                            ]
                        ],
                        [
                            'attribute' => 'first_name', 'value' => 'info.first_name',
                            'options' => [
                                'style' => 'width: 10%'
                            ]
                        ],
                        [
                            'attribute' => 'last_name', 'value' => 'info.last_name',
                            'options' => [
                                'style' => 'width: 10%'
                            ]
                        ],
                        [
                            'attribute' => 'patronymic', 'value' => 'info.patronymic',
                            'options' => [
                                'style' => 'width: 10%'
                            ]
                        ],
                        [
                            'attribute' => 'phone', 'value' => 'info.phone',
                            'options' => [
                                'style' => 'width: 10%'
                            ]
                        ],
                        [
                            'attribute' => 'age', 'value' => 'info.age',
                            'options' => [
                                'style' => 'width: 10%'
                            ]
                        ],
                        'status',
                        ['class' => 'yii\grid\ActionColumn',
                            'template'=>'{update}{delete}',
                            'buttons'=>[
                                'delete' => function ($url, $model) {
                                    if ($model->username !== 'admin') {
                                        return Html::a(' <span class="glyphicon glyphicon-trash"></span>', $url, [
                                            'title' => Yii::t('yii', 'delete'),
                                        ]);
                                    }
                                },
                                'update' => function ($url, $model) {
                                    if ($model->username !== 'admin') {
                                        return Html::a(' <span class="glyphicon glyphicon-pencil"></span>', $url, [
                                            'title' => Yii::t('yii', 'delete'),
                                        ]);
                                    }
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
