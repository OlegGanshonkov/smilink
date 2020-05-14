<?php

namespace app\modules\panel;

use Yii;

/**
 * panel module definition class
 */
class Module extends \yii\base\Module
{
    /**
     * {@inheritdoc}
     */
    public $controllerNamespace = 'app\modules\panel\controllers';

    /**
     * @var string
     */
    public $layout = 'main';

    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();

        Yii::setAlias('@teaserImages', Yii::getAlias('@webroot') . '/uploads/images/teaser');
        Yii::setAlias('@webTeaserImages', Yii::getAlias('@web') . '/uploads/images/teaser');
        // custom initialization code goes here
    }
}
