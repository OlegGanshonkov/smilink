<?php

use app\modules\panel\models\Company;
use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View
 * @var $model app\modules\panel\models\CompanyCategory
 */
$this->title = Yii::t('app', 'Изменение категории компании');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="panel">
    <div class="panel-body">
        <h4><?= $this->title; ?></h4>
        <?= $this->render('_form', [
            'model' => $model,
        ]); ?>
    </div>
</div>
