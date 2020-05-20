<?php
/**
 * YiiPress Project.
 *
 * @author Max Alexandrov <max@7u3.ru>
 * @link https://copymerce.ru/
 * @copyright Copyright (c) Max Alexandrov, MERCIUM LLC, 2017
 */

/* @var $this yii\web\View */

$toast = [
    'enabled' => true,
    'options' => [
        'positionClass' => 'toast-top-right',
        'closeButton' => true,
        'debug' => false,
        'newestOnTop' => false,
        'progressBar' => true,
        'preventDuplicates' => false,
        'onclick' => null,
        'showDuration' => '30000',
        'hideDuration' => '1000',
        'timeOut' => '30000',
        'extendedTimeOut' => '1000',
        'showEasing' => 'swing',
        'hideEasing' => 'linear',
        'showMethod' => 'fadeIn',
        'hideMethod' => 'fadeOut',
    ],
];

$flashes = Yii::$app->getSession()->getAllFlashes();
if ($toast['enabled'] && is_array($flashes) && !empty($flashes)) {
    $js = [];
    foreach ($flashes as $key => $message) {
        $timer = $toast['options']['showDuration'];
        if ($key == 'error') {
            $key = 'danger';
        }
        $js[] = "$.niftyNoty({type:'$key',message:'$message',container:'floating',timer:$timer});";
    }
    if (!empty($js)) {
        $this->registerJs('window.onload=function(){' . implode('', $js) . '};', \yii\web\View::POS_END);
    }
}
?>
<?php if ($toast['enabled'] === false): ?>
    <div class="row">
        <div class="col-lg-12">
            <?php if (Yii::$app->session->hasFlash('success')): ?>
                <div class="alert alert-success alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">
                        <i class="pci-cross pci-circle"></i>
                    </button>
                    <?= Yii::$app->getSession()->getFlash('success'); ?>
                </div>
            <?php endif; ?>
            <?php if (Yii::$app->session->hasFlash('info')): ?>
                <div class="alert alert-info alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">
                        <i class="pci-cross pci-circle"></i>
                    </button>
                    <?= Yii::$app->getSession()->getFlash('info'); ?>
                </div>
            <?php endif; ?>
            <?php if (Yii::$app->session->hasFlash('warning')): ?>
                <div class="alert alert-warning alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">
                        <i class="pci-cross pci-circle"></i>
                    </button>
                    <?= Yii::$app->getSession()->getFlash('warning'); ?>
                </div>
            <?php endif; ?>
            <?php if (Yii::$app->session->hasFlash('danger')): ?>
                <div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">
                        <i class="pci-cross pci-circle"></i>
                    </button>
                    <?= Yii::$app->getSession()->getFlash('danger'); ?>
                </div>
            <?php endif; ?>
            <?php if (Yii::$app->session->hasFlash('error')): ?>
                <div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">
                        <i class="pci-cross pci-circle"></i>
                    </button>
                    <?= Yii::$app->getSession()->getFlash('error'); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
