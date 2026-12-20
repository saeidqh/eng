<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\engineering\models\Poi */

$this->title = 'Update Poi: ' . $model->poi_id;
$this->params['breadcrumbs'][] = ['label' => 'Pois', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->poi_id, 'url' => ['view', 'id' => $model->poi_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="poi-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
