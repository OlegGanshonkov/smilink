<?php
/**
 * YiiPress Project.
 *
 * @author Max Alexandrov <max@7u3.ru>
 * @link https://copymerce.ru/
 * @copyright Copyright (c) Max Alexandrov, MERCIUM LLC, 2017
 */

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use rmrevin\yii\fontawesome\FAS;

/** @var \yii\web\View $this */
/* @var \yii2tech\config\Item[] $models */

$this->title  = 'Настройки системы';
?>
<div class="panel">
    <div class="panel-body">

        <?= $this->render('../_template/flash-messages') ?>

        <?php $form = ActiveForm::begin(); ?>

        <?php foreach ($models as $key => $model): ?>
            <?php
            $field = $form->field($model, "[{$key}]value");
            $field->hint(Html::tag(
                'small',
                $model->description,
                [
                    'class' => 'text-muted',
                ]
            ));
            $inputType = ArrayHelper::remove($model->inputOptions, 'type');
            switch ($inputType) {
                case 'checkbox':
                    $field->checkbox();
                    break;
                case 'textarea':
                    $field->textarea();
                    break;
                case 'dropDown':
                    $field->dropDownList($model->inputOptions['items']);
                    break;
                case 'phone':
                    $field->widget(\yii\widgets\MaskedInput::class, [
                        'mask' => '+9 (999) 999-9999',
                    ]);
            }
            echo $field;
            ?>
        <?php endforeach; ?>

        <hr/>

        <div class="form-group">
            <?= Html::a(
                ' Восстановить умолчания',
                ['default'],
                [
                    'class' => 'btn btn-danger',
                    'data-confirm' => 'Вы действительно хотите восстановить настройки по умолчанию?',
                ]
            ); ?>
            <?= Html::submitButton(
                    ' Сохранить',
                [
                    'class' => 'btn btn-primary',
                ]
            ) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>