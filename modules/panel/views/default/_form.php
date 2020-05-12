<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\User */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="user-form">
    <?php $form = ActiveForm::begin(['id' => 'contact-form', 'layout' => 'default']); ?>
        <?php if ($model->errors): ?>
            <div class="group">
                <div class="row">
                    <div class="alert alert-danger">
                        <strong>Ошибка</strong><br>
                        <p>
                            <?php echo Html::errorSummary($model) ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <div class="group">
            <h4>Данные для авторизации</h4>
            <hr>
            <div class="row">
                <div class="col-sm-6">
                    <?= $form->field($model, 'username')->textInput(['maxlength' => true]); ?>
                </div>
                <div class="col-sm-6">
                    <?= $form->field($model, 'email')->textInput(['maxlength' => true]); ?>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <?= $form->field($model, 'password')->passwordInput(['maxlength' => true]); ?>
                </div>
                <div class="col-sm-6">
                    <?= $form->field($model, 'passwordConfirm')->passwordInput(['maxlength' => true]); ?>
                </div>
            </div>
        </div>
        <div class="group">
            <h4>Личные данные</h4>
            <hr>
            <div class="row">
                <div class="col-sm-3">
                    <?= $form->field($info, 'first_name')->textInput(['maxlength' => true]); ?>
                </div>
                <div class="col-sm-3">
                    <?= $form->field($info, 'last_name')->textInput(['maxlength' => true]); ?>
                </div>
                <div class="col-sm-3">
                    <?= $form->field($info, 'patronymic')->textInput(['maxlength' => true]); ?>
                </div>
                <div class="col-sm-3">
                    <?= $form->field($info, 'age')->textInput([
                        'maxlength' => true,
                        'type' => 'number'
                    ]); ?>
                </div>
                <div class="col-sm-3">
                    <?= $form->field($info, 'phone')->textInput(['maxlength' => true]); ?>
                </div>
            </div>
        </div>
        <div class="group">
            <h4>Прочее</h4>
            <hr>
            <div class="row">
                <div class="col-sm-6">
                    <?= $form->field($model, 'status')->dropDownList(
                        \app\models\User::getUserStatusLabels()
                    ); ?>
                </div>
            </div>
        </div>
        <hr/>
        <?php if ($model->isNewRecord): ?>
            <?= Html::submitButton(
                    'Создать', ['class' => 'btn btn-primary']
            ); ?>
        <?php else: ?>
            <?= Html::submitButton(
                'Обновить', ['class' => 'btn btn-primary']
            ); ?>
        <?php endif; ?>
    <?php ActiveForm::end(); ?>
</div>
