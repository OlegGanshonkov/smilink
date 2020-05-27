<?php

namespace app\components\helpers;

use conquer\codemirror\CodemirrorAsset;
use conquer\codemirror\CodemirrorWidget;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\MaskedInput;

/**
 * Class FormHelper
 *
 * @package app\componets\helpers
 */
class FormHelper
{
    /**
     * @param $form
     * @param $model
     * @param $key
     * @return mixed
     */
    public static function getInput($form, $model, $key)
    {
        if ($options = ArrayHelper::remove($model->inputOptions, 'options')) {
            $field = $form->field($model, "[{$key}]value", compact('options'));
        } else {
            $field = $form->field($model, "[{$key}]value");
        }
        $field->hint(Html::tag(
            'small',
            $model->description,
            [
                'class' => 'text-muted',
            ]
        ));
        switch (ArrayHelper::remove($model->inputOptions, 'type')) {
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
                $field->widget(MaskedInput::class, [
                    'mask' => '+9 (999) 999-9999',
                ]);
                break;
            case 'codeMirrorText':
                $field->widget(
                    CodemirrorWidget::class,
                    [
                        'assets' => [
                            CodemirrorAsset::THEME_3024_NIGHT,
                        ],
                        'settings' => [
                            'lineNumbers' => true,
                            'mode' => 'plain/text'
                        ]
                    ]
                );
                break;
            case 'codeMirrorJS':
                $field->widget(
                    CodemirrorWidget::class,
                    [
                        'assets' => [
                            CodemirrorAsset::MODE_JAVASCRIPT,
                            CodemirrorAsset::KEYMAP_EMACS,
                            CodemirrorAsset::ADDON_EDIT_MATCHBRACKETS,
                            CodemirrorAsset::ADDON_COMMENT,
                            CodemirrorAsset::ADDON_DIALOG,
                            CodemirrorAsset::ADDON_SEARCHCURSOR,
                            CodemirrorAsset::ADDON_SEARCH,
                            CodemirrorAsset::THEME_MONOKAI,
                        ],
                        'settings' => [
                            'lineNumbers' => true,
                            'keyMap' => 'emacs',
                            'theme' => 'monokai',
                        ]
                    ]
                );
        }
        return $field;
    }
}