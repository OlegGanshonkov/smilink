<?php

use app\modules\panel\models\Company;
use app\modules\panel\models\CompanyCategory;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 * @var Company $model
 * @var yii\widgets\ActiveForm $form
 */
?>
<div class="company-form">
    <?php
    $form = ActiveForm::begin([
        'id' => 'companyForm',
        'enableAjaxValidation' => true,
        'validateOnChange' => true,
    ]);
    ?>
    <div class="clearfix">
        <div style="float: left;">
            <?= $form->field($model, 'category')->dropDownList(CompanyCategory::getList(), [
                'prompt' => 'Выберите категорию...',
            ]); ?>
        </div>
        <div style="float: left;">
            <?= Html::a('[Добавить категорию]', ["/panel/company-category"]); ?>
        </div>
    </div>

    <?= $form->field($model, 'name')->textInput(); ?>
    <?= $form->field($model, 'status')->dropDownList(Company::STATUSES, [
        'prompt' => 'Выберите статус...',
    ]); ?>
    <?= Html::submitButton($model->isNewRecord ? 'Создать' : "Обновить", ['class' => '']); ?>
    <?php ActiveForm::end(); ?>

</div>
