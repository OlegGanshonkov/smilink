<?php

use app\modules\panel\models\Company;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View
 * @var $model app\modules\panel\models\CompanyCategory
 * @var $dataProvider yii\data\ActiveDataProvider
 * @var $searchModel app\modules\panel\models\CompanyCategorySearch
 */
$this->title = Yii::t('app', 'Создание категории компании');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="panel">
    <div class="panel-body">
        <h4><?= $this->title; ?></h4>
        <?= $this->render('_form', [
            'model' => $model,
        ]); ?>
        <div style="padding-top: 30px;">
            <hr/>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'columns' => [
                    [
                        'attribute' => 'id', 'format' => 'raw',
                        'value' => function ($model) {
                            /** @var CompanyCategory $model */
                            return $model->id;
                        },
                    ],
                    [
                        'attribute' => 'name', 'format' => 'raw',
                        'value' => function ($model) {
                            /** @var CompanyCategory $model */
                            return $model->name;
                        },
                    ],
                    ['class' => 'yii\grid\ActionColumn',
                        'template' => '{update}{delete}',
                        'buttons' => [
                            'delete' => function ($url) {
                                return Html::a(' <span class="glyphicon glyphicon-trash"></span>', $url, [
                                    'title' => Yii::t('yii', 'delete'),
                                    'data' => [
                                        'confirm' => 'Вы уверены что хотите удалить категорию?',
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
            ]); ?>
        </div>
    </div>
</div>
