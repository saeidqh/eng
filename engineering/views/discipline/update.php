<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\engineering\models\Discipline */

$this->title = 'Update Discipline: ' . $model->discipline_id;
$this->params['breadcrumbs'][] = ['label' => 'Disciplines', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->discipline_id, 'url' => ['view', 'id' => $model->discipline_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="discipline-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
