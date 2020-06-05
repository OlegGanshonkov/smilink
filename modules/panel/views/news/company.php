<?php

use yii\helpers\Html;
use yii\grid\GridView;
use \yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $searchModel app\modules\panel\models\NewsSearch */

$this->registerCss(<<<CSS
    .modal-dialog {
        width: 60% !important;
    }
CSS
);
$this->title = Yii::t('app', 'Новости');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="panel">
    <div class="panel-body">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <hr/>
                <?php Pjax::begin(); ?>
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => $searchModel,
                        'columns' => [
                            [
                                'attribute' => 'id', 'format' => 'raw',
                                'filter' => false,
                                'value' => function ($model) {
                                    /** @var \app\modules\panel\models\News $model */
                                    return $model->id;
                                },
                                'options' => [
                                    'style' => 'width: 4%'
                                ]
                            ],
                            [
                                'attribute' => 'name', 'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var \app\modules\panel\models\News $model */
                                    return $model->name;
                                }
                            ],
                            [
                                'attribute' => 'image',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var \app\modules\panel\models\News */
                                    return Html::img(
                                        $model->getThumbUploadUrl('image', 'small_preview'),
                                        [
                                            'width' => 48,
                                            'height' => 48,
                                        ]
                                    );
                                },
                            ],
                            [
                                'attribute' => 'category', 'format' => 'raw',
                                'filter' => \app\modules\panel\models\NewsCategory::getFilter(),
                                'value' => function ($model) {
                                    /** @var \app\modules\panel\models\News $model */
                                    if (isset($model->categories)) {
                                        return $model->categories->name;
                                    }
                                }
                            ],
                            'status',
                            ['class' => 'yii\grid\ActionColumn',
                                'template'=>'{update}{delete-company}',
                                'buttons'=>[
                                    'delete-company' => function ($url, $model, $key) use ($searchModel) {
                                        return Html::a(' <span class="glyphicon glyphicon-trash"></span>',
                                            ['/panel/news/delete-company',
                                                'id' => $model->id, 'companyId' => $searchModel->company],
                                            [
                                            'title' => Yii::t('yii', 'delete'),
                                            'data' => [
                                                'confirm' => 'Вы уверены что хотите удалить новость из компании?',
                                                'method' => 'post',
                                            ],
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
