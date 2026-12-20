<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\engineering\models\Mdr */

$this->title = 'ویرایش مدرک: ' . $model->doc_number;
$this->params['breadcrumbs'][] = ['label' => 'MDR', 'url' => ['list']];
$this->params['breadcrumbs'][] = 'ویرایش';
?>
<div class="mdr-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>