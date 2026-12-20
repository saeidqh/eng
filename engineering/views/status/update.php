<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\engineering\models\Status */

$this->title = 'ویرایش وضعیت: ' . $model->status_name;
$this->params['breadcrumbs'][] = ['label' => 'وضعیت‌ها', 'url' => ['list']];
$this->params['breadcrumbs'][] = 'ویرایش';
?>
<div class="status-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>