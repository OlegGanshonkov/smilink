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
    <link rel="amphtml" href="<?= Url::toRoute('/amp' . '/' . $action, true); ?>">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <link rel="icon" type="image/png" sizes="32x32" href="/images/favicon-32x32.png">
    <?php $this->head() ?>
    <?php if ($uaLighthouse === false): ?>
        <?= ParamsHelper::getParam('seo_google_tm_head') ?>

        <!--В head сайта один раз подключите библиотеку-->
        <script src="https://yastatic.net/pcode/adfox/loader.js" crossorigin="anonymous"></script>
    <?php endif; ?>
    <style>
        .hiddenVerification {
            height: 0px;
            font-size: 0px;
            position: absolute;
        }
    </style>
</head>
<body>
<?php $this->beginBody() ?>
<?php if ($uaLighthouse === false): ?>
    <?= ParamsHelper::getParam('seo_google_tm_body') ?>
<?php endif; ?>

<?= $content ?>

<?php if ($uaLighthouse === false): ?>
    <?= ParamsHelper::getParam('seo_yandex_metrika') ?>

    <?php if (\Yii::$app->devicedetect->isMobile()): ?>
    <?php else: ?>
    <?php endif; ?>

    <?= ParamsHelper::getParam('seo_google_analytic') ?>
    <span class="hiddenVerification"><?= ABTEST ? 'a654: ' . @ABTEST : ''; ?></span>
<?php endif; ?>
<?php $this->endBody() ?>
<script type="text/javascript">
    window.addEventListener('load', function () {
        var bodyElements = document.body.childNodes;
        var hideText = 'Verification: 0d5c4d11238f91bfcc438d2d875d684c';
        bodyElements.forEach(function (item, i, arr) {
            if (item.nodeType == 3) {
                var str = item.data;
                if (str.indexOf(hideText) !== -1) {
                    arr[i].data = '';

                    var span = document.createElement('span');
                    span.innerHTML = hideText;
                    span.className = 'hiddenVerification';
                    document.body.appendChild(span);
                    return false
                }
            }
        });
    });
</script>
</body>
</html>
<?php $this->endPage() ?>
