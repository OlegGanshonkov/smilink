<?php
/* @var \yii\web\View $this */
?>

<!-- MODAL BODY BEGIN-->
<div class="panel panel-custom">
    <!--Panel heading-->
    <div class="panel-heading">
        <h3 class="panel-title"><?= $title ?></h3>
    </div>
    <!--Panel body-->
    <div class="panel-body">
        <iframe name="form" width="100%" height="415px" src="/panel/news-category/create-form" frameborder="0"></iframe>
    </div>
    <div class="modal-footer">
        <button data-dismiss="modal" class="btn btn-danger" type="button">Закрыть</button>
        <button onclick="window.form.$('form').submit()" class="btn btn-success" type="button">
            Создать
        </button>
    </div>
</div>
<!-- MODAL BODY END-->