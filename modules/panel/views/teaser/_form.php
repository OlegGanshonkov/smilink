<?php

use app\modules\panel\models\Company;
use app\modules\panel\models\TeaserCategory;
use app\modules\panel\models\Teaser;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use developit\jcrop\Jcrop;

/**
 * @var yii\web\View $this
 * @var Teaser $model
 * @var yii\widgets\ActiveForm $form
 * @var $company int
 */
?>
    <div class="company-form">
        <?php
        $form = ActiveForm::begin([
            'id' => 'teaserForm',
            'enableAjaxValidation' => true,
            'validateOnChange' => true,
        ]);
        ?>
        <?= $form->field($model, 'company')->hiddenInput(['value' => $company])->label(false); ?>
        <?= $form->field($model, 'status')->hiddenInput(['value' => $model->status])->label(false); ?>

        <div style="">
            <?= $form->field($model, 'image')->widget(Jcrop::class, [
                'uploadUrl' => Url::toRoute('/panel/teaser/upload'),
                'width' => 300,
                'height' => 225,
                'thumbnailWidth' => 300,
                'thumbnailHeight' => 225,
            ]) ?>
        </div>
        <?= $form->field($model, 'name')->textInput(); ?>
        <?= $form->field($model, 'url')->textInput(); ?>
        <div class="clearfix">
            <div style="float: left;">
                <?= $form->field($model, 'category')->dropDownList(TeaserCategory::getList(), [
                    'prompt' => 'Выберите категорию...',
                ]); ?>
            </div>
            <div style="float: left;">
                <?= Html::a('[Добавить категорию]', ["/panel/teaser-category"]); ?>
            </div>
        </div>
        <?= Html::submitButton("Сохранить", ['class' => 'btn btn-success']); ?>
        <?php ActiveForm::end(); ?>

    </div>

<?php
// fix image show
$script = <<< JS
    $(function() {
        let img = $('.jcrop-thumbnail');
        if (img.length > 0 && img.attr('src').length > 0 &&  img.hasClass('hide')){
            img.removeClass('hide');
        }
    });
JS;
$this->registerJs($script, yii\web\View::POS_END);