<?php
/**
 * @var \yii\web\View $this
 */
use yii\helpers\Html;
use \app\modules\panel\assets\PanelAsset;
?>
<?php PanelAsset::register($this); ?>

<!-- ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

<?php $this->beginPage() ?>
    <!DOCTYPE html>
    <html lang="<?= Yii::$app->language ?>">
        <head>
            <meta charset="<?= Yii::$app->charset ?>">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <title><?= Html::encode($this->title) ?></title>
            <?= Html::csrfMetaTags() ?>
            <?php $this->head() ?>
        </head>
        <body>
            <?php $this->beginBody() ?>
                <div id="container" class="mainnav-lg">
                    <?= $this->render('../_template/header') ?>
                    <div class="boxed">
                        <?= $this->render('../_template/content', compact('content')) ?>
                        <?= $this->render('../_template/nav') ?>
                    </div>
                    <?= $this->render('../_template/footer') ?>
                </div>
                <?= $this->render('../_template/ajax-modal') ?>
            <?php $this->endBody() ?>
        </body>
    </html>
<?php $this->endPage() ?>