<?php
use \yii\helpers\Url;
/* @var \yii\web\View $this */
?>
<?php
    $url = Url::to(['/panel/news-category/update-form', 'id' => $id]);
?>
<!-- MODAL BODY BEGIN-->
<div class="panel panel-custom">
    <!--Panel heading-->
    <div class="panel-heading">
        <h3 class="panel-title"><?= $title ?></h3>
    </div>
    <!--Panel body-->
    <div class="panel-body">
        <iframe name="form" width="100%" height="348px" src="<?php echo $url ?>" frameborder="0"></iframe>
    </div>
    <div class="modal-footer">
        <button data-dismiss="modal" class="btn btn-danger" type="button">Закрыть</button>
        <button onclick="window.form.$('form').submit()" class="btn btn-success" type="button">
            Обновить
        </button>
    </div>
</div>
<!-- MODAL BODY END-->