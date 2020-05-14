<?php

/** @var \yii\web\View $this */
/** @var \app\models\User $user */
/** @var \app\models\User $model */
/** @var \app\models\UserInfo $info */

\app\modules\panel\assets\PanelAsset::register($this);

$this->title = 'Создание учетной записи ';
$this->params['pageTitle'] = 'Создание учетной записи <strong class="text-warning"></strong>';
$this->params['breadcrumbs'][] = ['label' => 'Пользователи', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'Создание учетной записи'];
?>
<div class="panel">
    <div class="panel-body">
        <?php echo $this->render('_form', compact('model', 'success')) ?>
    </div>
</div>
