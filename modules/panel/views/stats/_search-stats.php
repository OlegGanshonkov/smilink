<?php

use app\modules\panel\models\StatsSearch;
use yii\bootstrap\ActiveForm;
use yii\bootstrap\Html;
use kartik\datetime\DateTimePicker;
use \app\modules\panel\models\Stats;
use \app\modules\panel\models\StatsUTMSource;
use \yii\helpers\ArrayHelper;
use \app\modules\panel\models\StatsTarget;
use \app\modules\panel\models\StatsPartner;

/* @var $searchModel StatsSearch */

?>
<?php $layout = <<< HTML
    <span class="input-group-addon">с</span>
        {input1}
    <span class="input-group-addon">по</span>
        {input2}
    <span class="input-group-addon kv-date-remove">
        <i class="glyphicon glyphicon-remove"></i>
    </span>
HTML;
?>
<div class="panel">
    <!--Panel heading-->
    <div class="panel-heading">
        <div class="panel-control">
            <button class="btn btn-default" data-panel="minmax"><i class="demo-psi-chevron-up"></i></button>
        </div>
        <h3 class="panel-title">Фильтр</h3>
    </div>
    <!--Panel body-->
    <div class="collapse in">
        <div class="panel-body">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <?php $form = ActiveForm::begin(['method' => 'get', 'action' => ['index']]) ?>
                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">
                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                    <?= $form->field($searchModel, 'dateBegin')->widget(DateTimePicker::class, [
                                        'pluginOptions' => [
                                            'language' => 'ru',
                                            'autoclose' => true,
                                            'format' => 'dd.mm.yyyy',
                                        ],
                                        'options' => [
                                            'placeholder' => 'Выберите дату',
                                            'value' => date('d.m.Y', $searchModel->dateBegin)
                                        ]
                                    ]); ?>
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                    <?= $form->field($searchModel, 'dateAfter')->widget(DateTimePicker::class, [
                                        'pluginOptions' => [
                                            'language' => 'ru',
                                            'autoclose' => true,
                                            'format' => 'dd.mm.yyyy',
                                        ],
                                        'options' => [
                                            'placeholder' => 'Выберите дату',
                                            'value' => date('d.m.Y', $searchModel->dateAfter)
                                        ]
                                    ]); ?>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">
                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                    <?= $form->field($searchModel, 'category')->dropDownList(
                                        Stats::getCategoryName(), [
                                            'prompt' => 'Выберите категорию...'
                                        ]
                                    ) ?>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">
                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                    <?= $form->field($searchModel, 'us')->dropDownList(
                                        ArrayHelper::map(StatsUTMSource::find()->all(), 'id', 'name'), [
                                            'prompt' => 'Выберите источник...'
                                        ]
                                    ) ?>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">
                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                    <?= $form->field($searchModel, 't')->dropDownList(
                                        ArrayHelper::map(StatsTarget::find()->all(), 'id', 'name'), [
                                            'prompt' => 'Выберите метку...'
                                        ]
                                    ) ?>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">
                                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                    <?= $form->field($searchModel, 'p')->dropDownList(
                                        ArrayHelper::map(StatsPartner::find()->all(), 'id', 'name'), [
                                            'prompt' => 'Выберите партнёра...'
                                        ]
                                    ) ?>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                                <div class="col-sm-12">
                                    <label class="control-label" for="statssearch-dateafter">Группы</label>
                                    <div class="input-group form-group">
                                        <?= Html::a(' По записям', ['items'], [
                                                'class' => 'btn btn-success',
                                            ]
                                        ) ?>
                                        &nbsp;&nbsp;
                                        <?= Html::a(' По источникам', ['source'], [
                                                'class' => 'btn btn-success',
                                            ]
                                        ) ?>
                                        &nbsp;&nbsp;
                                        <?= Html::a(' По меткам', ['targets'], [
                                                'class' => 'btn btn-success',
                                            ]
                                        ) ?>
                                        &nbsp;&nbsp;
                                        <?= Html::a(' По партнерам', ['partners'], [
                                                'class' => 'btn btn-success',
                                            ]
                                        ) ?>
                                        &nbsp;&nbsp;
                                        <?= Html::a(' По категориям', ['category'], [
                                                'class' => 'btn btn-success',
                                            ]
                                        ) ?>
                                        &nbsp;&nbsp;
                                        <?= Html::a(' По дате', ['date'], [
                                                'class' => 'btn btn-success',
                                            ]
                                        ) ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">
                                    <div class="input-group">
                                        <?= Html::a(
                                            'Сегодня',
                                            [
                                                'stats/index',
                                                'StatsSearch[dateBegin]' => date('d.m.Y', strtotime('now')),
                                                'StatsSearch[dateAfter]' => date('d.m.Y', strtotime('now')),
                                            ],
                                            [
                                                'class' => 'btn btn-' .
                                                (
                                                    $searchModel->dateBegin == date('d.m.Y', strtotime('now')) &&
                                                    $searchModel->dateAfter == date('d.m.Y', strtotime('now')) ?
                                                        'warning' : 'primary'
                                                ),
                                            ]
                                        ) ?>
                                        &nbsp;&nbsp;
                                        <?= Html::a(
                                            'Вчера',
                                            [
                                                'stats/index',
                                                'StatsSearch[dateBegin]' => date('d.m.Y', strtotime('yesterday')),
                                                'StatsSearch[dateAfter]' => date('d.m.Y', strtotime('yesterday')),
                                                'label' => 'yesterday',
                                            ],
                                            [
                                                'class' => 'btn btn-' .
                                                (
                                                    $searchModel->dateBegin == date('d.m.Y', strtotime('yesterday')) &&
                                                    $searchModel->dateAfter == date('d.m.Y', strtotime('yesterday')) ?
                                                        'warning' : 'primary'
                                                ),
                                            ]
                                        ) ?>
                                        &nbsp;&nbsp;
                                        <?= Html::a(
                                            'Месяц в целом',
                                            [
                                                'stats/index',
                                                'StatsSearch[dateBegin]' => date('d.m.Y',
                                                    mktime(0, 0, 0, date('m'), 1)),
                                                'StatsSearch[dateAfter]' => date('d.m.Y',
                                                    mktime(23, 59, 0, date('m'), date('t'))),
                                            ],
                                            [
                                                'class' => 'btn btn-' .
                                                (
                                                    $searchModel->dateBegin == date('d.m.Y', mktime(0, 0, 0, date('m'), 1)) &&
                                                    $searchModel->dateAfter == date('d.m.Y', mktime(23, 59, 0, date('m'), date('t'))) ?
                                                        'warning' : 'primary'
                                                ),
                                            ]
                                        ) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <?= Html::submitButton(
                             ' Найти',
                            [
                                'class' => 'btn btn-info',
                            ]
                        ) ?>
                        <?= Html::a(' Очистить', ['index'], [
                                'class' => 'btn btn-default',
                            ]
                        ) ?>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<br/>
