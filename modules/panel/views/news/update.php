<?php
/** @var \yii\web\View $this */
?>
<?php
    \app\modules\panel\assets\PanelAsset::register($this);
?>
<div class="panel">
    <div class="panel-body">
        <?php echo $this->render('_form', compact('model', 'success', 'updated')) ?>
    </div>
</div>
