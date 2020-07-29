<?php

use app\modules\panel\models\Company;
use app\modules\panel\models\Teaser;
use app\modules\panel\models\TeaserCategory;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $searchModel app\modules\panel\models\TeaserSearch */
/* @var $companyModel app\modules\panel\models\Company */
/* @var $company int */

$this->title = Yii::t('app', 'Тизеры') . " [{$companyModel->name}]";
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="panel">
    <div class="panel-body">
        <h4><?= $this->title; ?></h4>
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <?= Html::a('Создать тизер', Url::to(['/panel/teaser/create', 'company' => $company]), [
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
                            ],
                            'contentOptions' => function ($model, $key, $index, $column) {
                                return [
                                    'style' => 'cursor: pointer;',
                                    'onclick' => 'window.location.href="/panel/teaser/update?id=' . $model->id . '"',
                                    'title' => 'Изменить тизер'
                                    ,];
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
                            'attribute' => 'category', 'format' => 'raw',
                            'filter' => TeaserCategory::getList(),
                            'value' => function ($model) {
                                /** @var Teaser $model */
                                return $model->teaserCategory->name;
                            },
                        ],
                        [
                            'attribute' => 'image', 'format' => 'raw',
                            'value' => function ($model) {
                                /** @var Teaser $model */
                                return Html::img($model->image, ['width' => 150]);
                            },
                        ],
                        [
                            'attribute' => 'name', 'format' => 'raw',
                            'value' => function ($model) {
                                /** @var Teaser $model */
                                return $model->name;
                            },
                        ],
                        [
                            'attribute' => 'view',  'format' => 'raw',
                            'value' => function ($model) {
                                /** @var Teaser $model */
                                return $model->view;
                            },
                        ],
                        [
                            'attribute' => 'uniqueView', 'format' => 'raw',
                            'value' => function ($model) {
                                /** @var Teaser $model */
                                return $model->uniqueView;
                            },
                        ],
                        [
                            'attribute' => 'click', 'format' => 'raw',
                            'value' => function ($model) {
                                /** @var Teaser $model */
                                return $model->click;
                            },
                        ],
                        [
                            'attribute' => 'uniqueClick', 'format' => 'raw',
                            'value' => function ($model) {
                                /** @var Teaser $model */
                                return $model->uniqueClick;
                            },
                        ],
                        [
                            'attribute' => 'ctr', 'format' => 'raw',
                            'value' => function ($model) {
                                /** @var Teaser $model */
                                return round($model->ctr, 2) . '%';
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
