<?php

/* @var $this \yii\web\View */

/* @var $content string */

use yii\helpers\Html;
use app\assets\FrontAsset;
use app\components\helpers\ParamsHelper;

FrontAsset::register($this);
$this->title = 'SMN24 - Новостной портал';
$uaLighthouse = stripos(@$_SERVER['HTTP_USER_AGENT'], 'Lighthouse');
$mainUrl = @explode('/', Yii::$app->request->pathInfo)[0];

$this->registerJs(
    ParamsHelper::getParam('seo_simple_js_code'),
    \yii\web\View::POS_END
);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <?= ParamsHelper::getParam('seo_meta_tags') ?>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <?php if ($uaLighthouse === false): ?>
        <?= ParamsHelper::getParam('seo_google_tm_head') ?>
        <?php if (\Yii::$app->devicedetect->isMobile()): ?>
            <script src="https://yastatic.net/pcode/adfox/loader.js" crossorigin="anonymous"></script>
        <?php endif; ?>
    <?php endif; ?>
</head>
<body>
<?php $this->beginBody() ?>
<?php if ($uaLighthouse === false): ?>
    <?= ParamsHelper::getParam('seo_google_tm_body') ?>
<?php endif; ?>

<?php if (\Yii::$app->devicedetect->isMobile()): ?>
    <!--AdFox START-->
    <!--yandex_med4good-->
    <!--Площадка: SMN24 / * / *-->
    <!--Тип баннера: Rich Media-->
    <!--Расположение: <верх страницы>-->
    <div id="adfox_15906686365492452"></div>
    <script>
        window.Ya.adfoxCode.create({
            ownerId: 339668,
            containerId: 'adfox_15906686365492452',
            params: {
                pp: 'g',
                ps: 'ecfo',
                p2: 'p',
                insertAfter: 'undefined',
                insertPosition: '0',
                stick: false,
                stickTo: 'auto',
                stickyColorScheme: 'light'
            }
        });
    </script>
<?php else: ?>
    <?= ParamsHelper::getParam('seo_yandex_rtb_before_content') ?>
<?php endif; ?>

<?= $content ?>

<?php if ($uaLighthouse === false): ?>
    <?= ParamsHelper::getParam('seo_yandex_metrika') ?>
<?php endif; ?>

<?php if (\Yii::$app->devicedetect->isMobile()): ?>

<?php else: ?>
    <?= ParamsHelper::getParam('seo_yandex_rtb') ?>
<?php endif; ?>


<?= ParamsHelper::getParam('seo_google_analytic') ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
