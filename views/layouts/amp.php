<?php

/* @var $this \yii\web\View */

/* @var $content string */

use yii\helpers\Url;

$canonical = isset($this->context->newsId) ?
    Url::toRoute('/', true) . Yii::$app->controller->action->id . '/' . $this->context->newsId :
    Url::toRoute('/', true);
?>
<?php $this->beginPage() ?>
<!doctype html>
<html amp lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <script async src="https://cdn.ampproject.org/v0.js"></script>
    <title>SMN24 - Новостной портал2</title>
    <link rel="canonical" href="<?= $canonical; ?>">
    <meta name="viewport" content="width=device-width,minimum-scale=1,initial-scale=1">
    <script type="application/ld+json">
        {
            "@context": "http://schema.org",
            "@type": "News",
            "headline": "SMN24 - Новостной портал",
            "datePublished": "2015-10-07T12:02:41Z",
            "publisher": "smn24.com",
            "author": "@olaccursed",
            "image": [
                "/images/logo.png"
            ]
        }
    </script>
    <?= $this->render('ampBoilerplate'); ?>
    <?= $this->render('ampStyles'); ?>
    <script async custom-element="amp-analytics" src="https://cdn.ampproject.org/v0/amp-analytics-0.1.js"></script>
    <script async custom-element="amp-next-page" src="https://cdn.ampproject.org/v0/amp-next-page-1.0.js"></script>
    <script async custom-element="amp-bind" src="https://cdn.ampproject.org/v0/amp-bind-0.1.js"></script>
    <?php
    /*
    <meta
            name="amp-script-src"
            content="sha384-7wWUeFhmN9MA0DjCxuwVgmkRAMLcTZz-hA3Bw1yJLZoWxfpj6HDEHC-qg17HoWua"
    />
    <script async custom-element="amp-script" src="https://cdn.ampproject.org/v0/amp-script-0.1.js"></script>
    */
    ?>
</head>
<body>
<amp-analytics type="metrika">
    <script type="application/json">
        {
            "vars": {
                "counterId": "62749318"
            },
            "triggers": {
                "notBounce": {
                    "on": "timer",
                    "timerSpec": {
                        "immediate": false,
                        "interval": 15,
                        "maxTimerLength": 16
                    },
                    "request": "notBounce"
                }
            }
        }
    </script>
</amp-analytics>

<?php $this->beginBody() ?>
<div>
    <div id="page-2">
        <?= $this->render('@app/views/layouts/ampHead'); ?>
        <?= $content ?>
        <?= $this->render('@app/views/layouts/ampFooter'); ?>
    </div>
</div>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
