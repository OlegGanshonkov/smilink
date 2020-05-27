<?php

/* @var $this yii\web\View */

use app\components\helpers\ParamsHelper;

$this->title = 'My Yii Application';
?>

<?php
$yandexRtb01 = urlencode(ParamsHelper::getParam('news_yandex_rtb'));
?>

<div id="app" data-yandexRtb01="<?= $yandexRtb01; ?>"></div>