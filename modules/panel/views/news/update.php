<?php
/** @var \yii\web\View $this */
?>
<?php
    \app\modules\panel\assets\PanelAsset::register($this);
?>
<?php if ($success): ?>
    <?php
        $this->registerJs("
            $(document).ready(function() {
                window.parent.$.app.notify(
                    'Успех!', 'success', 'Новость успешно обновлена!'
                );
                window.parent.$('#simple-modal').modal('hide');
            });
            window.parent.$.pjax.reload({container: '#p0', async: false});
        ");
    ?>
<?php else: ?>
    <div class="panel">
        <div class="panel-body">
            <?php echo $this->render('_form', compact(
                'model', 'category', 'company'
            )) ?>
        </div>
    </div>
<?php endif; ?>