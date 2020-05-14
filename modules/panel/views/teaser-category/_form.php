<?php

use app\modules\panel\models\Company;
use app\modules\panel\models\CompanyCategory;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

/**
 * @var yii\web\View $this
 * @var TeaserCategory $model
 * @var yii\widgets\ActiveForm $form
 */
?>
<div class="company-form">
    <?php
    $form = ActiveForm::begin([
        'id' => 'teaserCategoryForm',
        'enableAjaxValidation' => true,
        'validateOnChange' => true,
    ]);
    ?>
    <?= $form->field($model, 'name')->textInput(); ?>
    <?= Html::submitButton($model->isNewRecord ? 'Создать' : "Обновить", ['class' => '']); ?>
    <?php ActiveForm::end(); ?>

</div>
