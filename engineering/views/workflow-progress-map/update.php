<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\engineering\models\WorkflowProgressMap */

$this->title = 'ویرایش درصد پیشرفت مرحله';
?>

<div class="workflow-progress-map-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>