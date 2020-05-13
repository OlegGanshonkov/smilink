<?php

namespace app\assets;

use yii\web\AssetBundle;

/**
 * Class VueJsAsset
 *
 * @package app\assets
 */
class VueJsAsset extends AssetBundle
{
    /**
     * @var string
     */
    public $sourcePath = '@bower/vue/dist';

    /**
     * @var array
     */
    public $js = [
        YII_ENV_PROD ? 'vue.min.js' : 'vue.js',
    ];

    /**
     * @var array
     */
    public $jsOptions = [
        'position' => \yii\web\View::POS_HEAD
    ];
}