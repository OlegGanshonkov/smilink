<?php

use app\modules\panel\models\News;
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

<?= $this->render('_search-news', compact(
    'searchModel', 'category'
)) ?>

<div class="panel">
    <div class="panel-body">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <?= Html::a('Создать новость', '#', [
                    'class' => 'btn btn-success',
                    'onclick' => "$.app.modal.ajax('/panel/news/create')"
                ]) ?>
                <hr/>
                <?php Pjax::begin(); ?>
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => $searchModel,
                        'columns' => [
                            [
                                'attribute' => 'id', 'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var News $model */
                                    return $model->id;
                                },
                                'options' => [
                                    'style' => 'width: 4%'
                                ]
                            ],
                            [
                                'attribute' => 'company', 'format' => 'raw',
                                'filter' => \app\modules\panel\models\NewsCompany::getFilter(),
                                'value' => function ($model) use ($searchModel) {
                                    /** @var News $model */
                                    $companyId = $searchModel->company;
                                    if ($companyId){
                                        $company = $model->getCompany($companyId)->one();
                                        return $company ? $company->name : '-';
                                    } else {
                                        $companies = \yii\helpers\ArrayHelper::getColumn($model->getAllCompanies()->all(), 'name');
                                        return $companies ? implode(',', $companies) : '-';
                                    }
                                }
                            ],
                            [
                                'attribute' => 'name', 'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var News $model */
                                    return $model->name;
                                }
                            ],
                            [
                                'attribute' => 'image',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var News */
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
                                'value' => function ($model) {
                                    /** @var News $model */
                                    if (isset($model->categories)) {
                                        return $model->categories->name;
                                    }
                                }
                            ],
                            'status',
                            [
                                'attribute' => 'view',  'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var News $model */
                                    return $model->view;
                                },
                            ],
                            [
                                'attribute' => 'uniqueView', 'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var News $model */
                                    return $model->uniqueView;
                                },
                            ],
                            [
                                'attribute' => 'click', 'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var News $model */
                                    return $model->click;
                                },
                            ],
                            [
                                'attribute' => 'uniqueClick', 'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var News $model */
                                    return $model->uniqueClick;
                                },
                            ],
                            [
                                'attribute' => 'ctr', 'format' => 'raw',
                                'value' => function ($model) {
                                    /** @var News $model */
                                    return round($model->ctr, 2) . '%';
                                },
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
