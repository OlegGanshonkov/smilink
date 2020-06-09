<?php

/* @var $this \yii\web\View */

/* @var $content string */

use yii\helpers\Html;
use app\assets\FrontAsset;
use app\components\helpers\ParamsHelper;
use yii\helpers\Url;

FrontAsset::register($this);
$this->title = 'SMN24 - Новостной портал';
$uaLighthouse = stripos(@$_SERVER['HTTP_USER_AGENT'], 'Lighthouse');
$mainUrl = @explode('/', Yii::$app->request->pathInfo)[0];

$this->registerJs(
    ParamsHelper::getParam('seo_simple_js_code'),
    \yii\web\View::POS_END
);
$customAction = Yii::$app->request->get('customAction');
$action = $customAction ? $customAction . '/' . Yii::$app->request->get('id') : '';
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <?= ParamsHelper::getParam('seo_meta_tags') ?>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="pmail-verification" content="0d5c4d11238f91bfcc438d2d875d684c">
    <link rel="amphtml" href="<?= Url::toRoute('/amp'.'/'.$action, true); ?>">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <?php if ($uaLighthouse === false): ?>
        <?= ParamsHelper::getParam('seo_google_tm_head') ?>

        <?php if (\Yii::$app->devicedetect->isMobile()): ?>
            <!--В head сайта один раз подключите библиотеку-->
            <script src="https://yastatic.net/pcode/adfox/loader.js" crossorigin="anonymous"></script>
        <?php endif; ?>
    <?php endif; ?>
</head>
<body>
<?php $this->beginBody() ?>
<?php if ($uaLighthouse === false): ?>
    <?= ParamsHelper::getParam('seo_google_tm_body') ?>

    <?php if (\Yii::$app->devicedetect->isMobile()): ?>
        <!--AdFox START-->
        <!--yandex_lifesmi-->
        <!--Площадка: SMN24 / * / *-->
        <!--Тип баннера: Перетяжка 100%-->
        <!--Расположение: <верх страницы>-->
        <div id="adfox_159107925185369444"></div>
        <script>
            window.Ya.adfoxCode.create({
                ownerId: 352224,
                containerId: 'adfox_159107925185369444',
                params: {
                    pp: 'g',
                    ps: 'ecrk',
                    p2: 'y'
                }
            });
        </script>

        <!-- Yandex.RTB R-A-584591-11 -->
        <div id="yandex_rtb_R-A-584591-11"></div>
        <script type="text/javascript">
            (function(w, d, n, s, t) {
                w[n] = w[n] || [];
                w[n].push(function() {
                    Ya.Context.AdvManager.render({
                        blockId: "R-A-584591-11",
                        renderTo: "yandex_rtb_R-A-584591-11",
                        async: true
                    });
                });
                t = d.getElementsByTagName("script")[0];
                s = d.createElement("script");
                s.type = "text/javascript";
                s.src = "//an.yandex.ru/system/context.js";
                s.async = true;
                t.parentNode.insertBefore(s, t);
            })(this, this.document, "yandexContextAsyncCallbacks");
        </script>
    <?php else: ?>
        <?= ParamsHelper::getParam('seo_yandex_rtb_before_content') ?>
    <?php endif; ?>
<?php endif; ?>

<?= $content ?>

<?php if ($uaLighthouse === false): ?>
    <?= ParamsHelper::getParam('seo_yandex_metrika') ?>

    <?php if (\Yii::$app->devicedetect->isMobile()): ?>

    <?php else: ?>
        <?= ParamsHelper::getParam('seo_yandex_rtb') ?>
    <?php endif; ?>

    <?= ParamsHelper::getParam('seo_google_analytic') ?>

<?php endif; ?>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
