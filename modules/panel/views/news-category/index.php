<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->registerCss(<<<CSS
    .modal-dialog {
        width: 60% !important;
    }
CSS
);

$this->title = Yii::t('app', 'Новости');
$this->params['br eadcrumbs'][] = $this->title;
?>

<div class="panel">
    <div class="panel-body">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <?= Html::a('Создать категорию', '#', [
                    'class' => 'btn btn-success',
                    'onclick' => "$.app.modal.ajax('/panel/news-category/create')"
                ]) ?>
                <hr/>
                <?php Pjax::begin(); ?>
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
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
                                }
                            ],
                            ['class' => 'yii\grid\ActionColumn',
                                'template'=>'{update}{delete}',
                                'buttons'=>[
                                    'delete' => function ($url) {
                                        return Html::a(' <span class="glyphicon glyphicon-trash"></span>', $url, [
                                            'title' => Yii::t('yii', 'delete'),
                                        ]);
                                    },
                                    'update' => function ($url) {
                                        return Html::a(' <span class="glyphicon glyphicon-pencil"></span>', '#', [
                                            'title' => Yii::t('yii', 'update'),
                                            'onclick' => "
                                                $.app.modal.ajax('{$url}')
                                            "
                                        ]);
                                    }
                                ],
                                'options' => [
                                    'style' => 'width: 10%'
                                ]
                            ],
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
