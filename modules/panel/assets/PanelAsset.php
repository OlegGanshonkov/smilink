<?php

namespace app\modules\panel\assets;

use yii\web\AssetBundle;

/**
 * Panel application asset bundle.
 */
class PanelAsset extends AssetBundle
{
    public $sourcePath = '@app/modules/panel/assets';

    public $css = [
        'css/main.css',
        'css/custom.css',
        'css/form.css'
    ];
    public $js = [
        'js/theme.js',
        'js/main.js'
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap\BootstrapPluginAsset',
        'app\assets\VueJsAsset',
    ];

    public $publishOptions = [
        'forceCopy' => true,
    ];
}
