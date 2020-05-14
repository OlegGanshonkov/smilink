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
            <div class="col-sm-12 group">
                <div class="alert alert-danger">
                    <strong>Ошибка</strong>
                    <br>
                    <p>
                        <?php echo Html::errorSummary($model) ?>
                    </p>
                </div>
            </div>
            <br>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="col-sm-12 group">
                <div class="alert alert-success">
                    <strong>Успех!</strong>
                    <br>
                    <p>
                        <?php if (isset($updated) && $updated): ?>
                            Новость успешно обновлена!
                        <?php else: ?>
                            Новость успешно создана!
                        <?php endif; ?>
                    </p>
                </div>
            </div>
            <br>
        <?php endif; ?>
        <div class="group">
            <div class="row">
                <div class="col-sm-12">
                    <?= $form->field($model, 'image', compact('template'))->fileInput(); ?>
                    <?php if (!empty($model->image)): ?>
                        <div class="col-sm-offset-2 col-sm-10">
                            <div class="form-group">
                                <?= Html::img(
                                    $model->getThumbUploadUrl('image'),
                                    [
                                        'id' => 'featured-image',
                                        'class' => 'img-responsive',
                                    ]
                                ) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-sm-12">
                    <?= $form->field($model, 'name', compact('template'))->textInput(); ?>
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
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <?= $form->field($model, 'category', [
                        'template' =>
                            '<div class="col-sm-2">{label}</div>
                                 <div class="col-sm-3">{input}</div>
                                 <span class="col-sm-offset-2 col-sm-3">{error}</span>'
                        ])->dropDownList([]);
                    ?>
                </div>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
