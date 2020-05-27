<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use dosamigos\ckeditor\CKEditor;
use \kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model \app\modules\panel\models\News */
/* @var $form yii\widgets\ActiveForm */
?>
<?php $this->registerCss(<<<CSS
    html {
        background: #ffffff !important;
    }
CSS
);
?>
<?php $this->registerJs(<<<JS
    new Vue({
        el: '.user-form',
        data: {
            'name': '$model->name',
            'cat' : '$model->category',
            'url' : '$model->url',
            'urlCat': '',
        },
        methods: {
            'getCatUrl': function(id) {
                $.get('/panel/news-category/get-category', {'id': id}).done((result) => {
                    this.urlCat = result.url;
                })
            }
        },
        watch: {
            'name': function(value) {
                this.url = $.app.transliteration(value);
            },
            'cat': function(value) {
                this.getCatUrl(value);
            }
        },
        mounted: function() {
            this.getCatUrl(this.cat);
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
<div class="user-form" v-cloak>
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
                    <?= $form->field($model, 'image', compact('template'))->fileInput(); ?>
                    <?php if (!empty($model->image)): ?>
                        <div class="col-sm-offset-2 col-sm-10">
                            <div class="form-group">
                                <?= Html::img(
                                    $model->getThumbUploadUrl('image'),
                                    [
                                        'id' => 'featured-image',
                                        'class' => 'img-responsive',
                                        'style' => 'max-height: 165px'
                                    ]
                                ) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-sm-12">
                    <?= $form->field($model, 'name', compact('template'))
                        ->textInput([
                            'v-model' => 'name',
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
                        ]);
                    ?>
                </div>
                <div class="col-sm-12">
                    <?= $form->field($model, 'url', [
                            'template' => '
                                <div class="col-sm-2 hidden">{label}</div>
                                <div class="col-sm-3 hidden">
                                    <input v-model="urlCat" disabled="disabled" type="text" class="form-control">
                                </div>
                                <div class="col-sm-1 hidden">
                                    <input name="News[urlCategory]" value="/" disabled="disabled"
                                     type="text" class="form-control text-center">
                                </div>
                                <div class="col-sm-6 hidden">{input}</div>
                                <span class="col-sm-offset-6 col-sm-6 hidden">{error}</span>
                            '
                            ])->textInput([
                                'v-model' => 'url',
                            ]
                        );
                    ?>
                </div>
                <div class="col-sm-12">
                    <?= $form->field($model, 'source_url', compact('template'))->textInput(); ?>
                </div>
                <div class="col-sm-12">
                    <?= $form->field($model, 'category', compact('template'))
                        ->dropDownList($category, [
                            'prompt' => 'Выберите категорию...',
                            'v-model' => 'cat'
                        ]);
                    ?>
                </div>
                <div class="col-sm-12">
                    <?= $form->field($model, 'listCompany', compact('template'))->widget(Select2::classname(), [
                            'data' => $company,
                            'options' => [
                                'placeholder' => 'Выберите компанию...',
                                'multiple' => true
                            ],
                        ]);
                    ?>
                </div>
            </div>
        </div>
    <?php ActiveForm::end(); ?>
</div>
