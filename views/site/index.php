<?php

/* @var $this yii\web\View */

use app\components\helpers\ParamsHelper;
use app\helpers\ExchangeHelper;

$exchange = urlencode(json_encode(ExchangeHelper::exchangeRates()));
$currentDate = urlencode(\Yii::$app->formatter->asDate(time(), 'php:d M Y'));
$yandexRtb01 = urlencode(ParamsHelper::getParam('news_yandex_rtb'));
?>

<div id="app"
     data-currentDate="<?= $currentDate; ?>"
     data-exchange="<?= $exchange; ?>"
     data-yandexRtb01="<?= $yandexRtb01; ?>"></div>