<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use dosamigos\ckeditor\CKEditor;

/* @var $this yii\web\View */
/* @var $model \app\modules\panel\models\News */
/* @var $form yii\widgets\ActiveForm */
?>
<?php $template = <<<HTML
    <div class="col-sm-2">{label}</div>
    <div class="col-sm-10">{input}</div>
    <span class="col-sm-offset-2 col-sm-10">{error}</span>
HTML;
?>
<div class="user-form">
    <?php $form = ActiveForm::begin(); ?>
        <?php if ($model->errors): ?>
            <?php $this->registerJs("
                window.parent.$.app.notify(
                    'Ошибка!', 'danger', '". Html::errorSummary($model) ."'
                );
            ") ?>
        <?php endif; ?>
        <div class="group">
            <div class="row">
                <div class="col-sm-12">
                    <?= $form->field($model, 'name', compact('template'))->textInput(); ?>
                </div>
                <div class="col-sm-12">
                    <?= $form->field($model, 'rss', compact('template'))->textInput(); ?>
                </div>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
