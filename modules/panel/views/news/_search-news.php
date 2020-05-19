<?php

use yii\bootstrap\ActiveForm;
use yii\bootstrap\Html;
use rmrevin\yii\fontawesome\FA;
use kartik\date\DatePicker;
use app\models\Lead;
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
                    <?php $form = ActiveForm::begin([
                        'layout' => 'default',
                        'method' => 'get',
                        'action' => [
                            'index'
                        ],
                    ]) ?>
                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6">
                                <?= $form->field($searchModel, 'category')->dropDownList(
                                    $category, [
                                        'prompt' => 'Выберите категорию...'
                                    ]
                                ) ?>
                            </div>
                        </div>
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
