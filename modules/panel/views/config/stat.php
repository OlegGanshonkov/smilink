<?php
/**
 * YiiPress Project.
 *
 * @author Max Alexandrov <max@7u3.ru>
 * @link https://copymerce.ru/
 * @copyright Copyright (c) Max Alexandrov, MERCIUM LLC, 2017
 */

use \app\components\helpers\FormHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var \yii\web\View $this */
/* @var \yii2tech\config\Item[] $models */

$this->title  = 'Настройки системы';
?>
<div class="panel">
    <div class="panel-body">

        <?= $this->render('../_template/flash-messages') ?>

        <?php $form = ActiveForm::begin(); ?>
            <h3>Настройки статистики</h3>
            <hr>
            <div class="col-sm-12">
                <?php foreach ($models as $key => $model): ?>
                    <?php if (stristr($model->id, '_', true) == 'stat'): ?>
                        <?php echo FormHelper::getInput($form, $model, $key); ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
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
                <?= Html::submitButton(' Сохранить', ['class' => 'btn btn-primary']) ?>
            </div>
        <?php ActiveForm::end(); ?>

    </div>
</div>