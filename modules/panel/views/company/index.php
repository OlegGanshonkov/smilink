<?php

use app\modules\panel\models\Company;
use app\modules\panel\models\CompanyCategory;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $searchModel app\modules\panel\models\CompanySearch */

$this->title = Yii::t('app', 'Компании');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="panel">
    <div class="panel-body">
        <h4><?= $this->title; ?></h4>
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <?= Html::a('Создать компанию', '/panel/company/create', [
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
                                /** @var Company $model */
                                return $model->id;
                            },
                            'options' => [
                                'style' => 'width: 10%;',
                            ],
                            'contentOptions' => function ($model, $key, $index, $column) {
                                return [
                                    'style' => 'cursor: pointer;',
                                    'onclick' => 'window.location.href="/panel/company/update?id=' . $model->id . '"',
                                    'title' => 'Изменить компанию'
                                    ,];
                            },
                        ],
                        [
                            'attribute' => 'category', 'format' => 'raw',
                            'filter' => CompanyCategory::getList(),
                            'value' => function ($model) {
                                /** @var Company $model */
                                return $model->companyCategory->name;
                            },
                        ],
                        [
                            'attribute' => 'status', 'format' => 'raw',
                            'filter' => Company::STATUSES,
                            'value' => function ($model) {
                                /** @var Company $model */
                                return Company::STATUSES[$model->status];
                            },
                        ],
                        [
                            'attribute' => 'name', 'format' => 'raw',
                            'value' => function ($model) {
                                /** @var Company $model */
                                return Html::a($model->name, Url::to(['/panel/teaser', 'company' => $model->id]),
                                    ['class' => 'btn btn-primary']);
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
                        [
                            'header' => 'Тизеры', 'format' => 'raw',
                            'value' => function ($model) {
                                return '0/0';
                            },
                        ],
                        ['class' => 'yii\grid\ActionColumn',
                            'template' => '{update}{delete}',
                            'buttons' => [
                                'delete' => function ($url) {
                                    return Html::a(' <span class="glyphicon glyphicon-trash"></span>', $url,
                                        [
                                            'title' => Yii::t('yii', 'delete'),
                                            'data' => [
                                                'confirm' => 'Вы уверены что хотите удалить компанию?',
                                                'method' => 'post',
                                            ],
                                        ]);
                                },
                                'update' => function ($url) {
                                    return Html::a(' <span class="glyphicon glyphicon-pencil"></span>', $url,
                                        [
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
