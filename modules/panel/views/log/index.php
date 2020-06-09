<?php

use yii\helpers\Url;
use yii\bootstrap\Html;
use yii\grid\GridView;
use yii\grid\ActionColumn;
use yii\helpers\StringHelper;
use yii\bootstrap\ActiveForm;
use yii\log\Logger;
use yii\widgets\Pjax;

/** @var \yii\web\View $this */
/** @var \app\models\log\LogSearch $searchModel */
/** @var \yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Системный лог';

$view = $this;

$this->registerCss(<<<CSS
    .modal-body {
        max-height: calc(100vh - 200px);
        overflow-y: auto;
    }
CSS
);
?>

<div class="panel">
    <div class="panel-body">

        <?= Html::a('Очистить все логи', [
            'delete-all-logs'
        ], [
            'class' => 'btn btn-danger',
            'onclick' => 'return confirm("Вы уверены, что хотите удалить все записи системного лога?");',
        ]) ?>

        <hr/>

        <?php $form = ActiveForm::begin(['method' => 'post', 'action' => Url::to(['group-actions'])]); ?>
        <?php Pjax::begin(); ?>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'columns' => [
                    [
                        'attribute' => 'log_time',
                        'format' => 'raw',
                        'value' => function ($model) {
                            /** @var \app\models\log\Log $model */
                            $date = date('Y-m-d\TH:i:s.', $model->log_time) .
                                explode('.', $model->log_time)[1] . 'Z';
                            $dt = new \DateTime($date);

                            return $dt->format('d.m.Y в H:i:s.u');
                        },
                    ],
                    [
                        'attribute' => 'level',
                        'format' => 'raw',
                        'enableSorting' => false,
                        'value' => function ($model) {
                            /** @var \app\models\log\Log $model */
                            if ($model->level === Logger::LEVEL_ERROR) {
                                return Html::tag(
                                    'span',
                                    'error',
                                    ['class' => 'label label-danger']
                                );
                            } elseif ($model->level === Logger::LEVEL_WARNING) {
                                return Html::tag(
                                    'span',
                                    'warning',
                                    ['class' => 'label label-warning']
                                );
                            } elseif ($model->level === Logger::LEVEL_INFO) {
                                return Html::tag(
                                    'span',
                                    'info',
                                    ['class' => 'label label-info']
                                );
                            } elseif ($model->level === Logger::LEVEL_PROFILE) {
                                return Html::tag(
                                    'span',
                                    'profile',
                                    ['class' => 'label label-success']
                                );
                            } elseif ($model->level === Logger::LEVEL_TRACE) {
                                return Html::tag(
                                    'span',
                                    'trace',
                                    ['class' => 'label label-primary']
                                );
                            } else {
                                return Html::tag(
                                    'span',
                                    'не определен',
                                    ['class' => 'label label-default']
                                );
                            }
                        },
                    ],
                    [
                        'attribute' => 'category',
                        'format' => 'raw',
                        'enableSorting' => false,
                        'value' => function ($model) {
                            /** @var \app\models\log\Log $model */
                            return $model->category;
                        },
                    ],
                    [
                        'attribute' => 'id',
                        'format' => 'raw',
                        'value' => function ($model) {
                            /** @var \app\models\log\Log $model */
                            return $model->id;
                        },
                    ],
                    [
                        'attribute' => 'message',
                        'format' => 'raw',
                        'enableSorting' => false,
                        'value' => function ($model) {
                            /** @var \app\models\log\Log $model */
                            return StringHelper::truncate($model->message, 50);
                        },
                    ],
                    [
                        'class' => ActionColumn::class,
                        'header' => 'Действия',
                        'template' => '<div class="btn-group">{view}{delete}</div>',
                        'buttons' => [
                            'view' => function ($url, $model, $key) use ($view) {
                                /** @var \app\models\log\Log $model */
                                $str = Html::button('<i class="glyphicon glyphicon-eye-open"></i>', [
                                    'class' => 'btn btn-default',
                                    'data-toggle' => 'modal',
                                    'data-target' => '#modal-' . $model->id,
                                ]);
                                $msg = htmlentities($model->message, ENT_QUOTES);
                                $str .= <<<HTML
                                    <div class="modal fade" id="modal-{$model->id}" role="dialog" tabindex="-1" aria-labelledby="demo-default-modal" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <!--Modal header-->
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal"><i class="pci-cross pci-circle"></i></button>
                                                    <h4 class="modal-title">Сообщение #{$model->id}</h4>
                                                </div>
                                                <!--Modal body-->
                                                <div class="modal-body">
                                                    <pre>{$msg}</pre>
                                                </div>
                                                <!--Modal footer-->
                                                <div class="modal-footer">
                                                    <button data-dismiss="modal" class="btn btn-default btn-hover-danger" type="button">Закрыть</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
HTML;
                                    $view->registerJs(<<<JS
                                        $("#modal-{$model->id}").on("show.bs.modal", function(e) {
                                            var width = $(document).width() - 300;
                                            $(this).find(".modal-dialog").css("width", width);
                                        });
JS
                                    );

                                return $str;
                            },
                            'delete' => function ($url, $model, $key) {
                                return false;
                            },
                        ],
                    ],
                ],
            ]); ?>
            <?php Pjax::end(); ?>
        <?php $form->end(); ?>
    </div>
</div>
