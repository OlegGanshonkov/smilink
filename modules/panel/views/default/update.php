<?php

use yii\bootstrap\{
    Html, ActiveForm
};
use rmrevin\yii\fontawesome\FA;
use app\models\User;

/** @var \yii\web\View $this */
/** @var \app\models\User $user */
/** @var \app\models\UserInfo $info */

$this->title = 'Обновление учетной записи ';
$this->params['pageTitle'] = 'Обновление учетной записи <strong class="text-warning"></strong>';
$this->params['breadcrumbs'][] = ['label' => 'Пользователи', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'Обновление учетной записи'];
?>
<div class="panel">
    <div class="panel-body">
        <?php echo $this->render('_form', compact('model', 'info')) ?>
    </div>
</div>
