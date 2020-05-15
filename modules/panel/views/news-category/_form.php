<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use dosamigos\ckeditor\CKEditor;

/* @var $this yii\web\View */
/* @var $model \app\modules\panel\models\NewsCategory */
/* @var $form yii\widgets\ActiveForm */
?>
<?php $this->registerJs(<<<JS
    new Vue({
        el: '.user-form',
        data: {
            'name': '$model->name', 'url': '$model->url'
        },
        watch: {
            'name': function(value) {
                this.url = $.app.transliteration(value);
            },
        }
    });
JS
)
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
            <?php if ($model->errors): ?>
                <?php $this->registerJs("
                    window.parent.$.app.notify(
                        'Ошибка!', 'danger', '". Html::errorSummary($model) ."'
                    );
                ") ?>
            <?php endif; ?>
        <?php endif; ?>
        <div class="group">
            <div class="row">
                <div class="col-sm-12">
                    <?= $form->field($model, 'name', compact('template'))
                            ->textInput([
                                'v-model' => 'name'
                            ]);
                    ?>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 anons-input">
                    <?= $form->field($model, 'content', compact('template'))
                            ->widget(CKEditor::className(), [
                                'options' => ['rows' => 3],
                                'preset' => 'basic'
                            ]
                        );
                    ?>
                </div>
                <div class="col-sm-12">
                    <?= $form->field($model, 'url', [
                            'template' => '
                                <div class="col-sm-2">{label}</div>
                                <div class="col-sm-10">{input}</div>
                                <span class="col-sm-offset-2 col-sm-10">{error}</span>
                            '
                        ])->textInput([
                            'v-model' => 'url'
                        ]);
                    ?>
                </div>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
