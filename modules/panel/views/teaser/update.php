<?php

use app\modules\panel\models\Company;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $model app\modules\panel\models\Teaser */
/* @var $company int */

$this->title = Yii::t('app', 'Изменение тизера');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="panel">
    <div class="panel-body">
        <h4><?= $this->title; ?></h4>
        <?= $this->render('_form', [
            'model' => $model,
            'company' => $company,
        ]); ?>
    </div>
</div>
