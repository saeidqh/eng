<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\engineering\models\Train */

$this->title = 'Update Train: ' . $model->train_id;
$this->params['breadcrumbs'][] = ['label' => 'Trains', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->train_id, 'url' => ['view', 'id' => $model->train_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="train-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
