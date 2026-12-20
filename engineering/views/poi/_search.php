<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\engineering\models\PoiSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="poi-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'poi_id') ?>

    <?= $form->field($model, 'project_id') ?>

    <?= $form->field($model, 'poi_name') ?>

    <?= $form->field($model, 'description') ?>

    <?= $form->field($model, 'approve_progress') ?>

    <?php // echo $form->field($model, 'approve_with_note_progress') ?>

    <?php // echo $form->field($model, 'rejected_progress') ?>

    <?php // echo $form->field($model, 'commented_progress') ?>

    <?php // echo $form->field($model, 'stamped_as_afc_progress') ?>

    <?php // echo $form->field($model, 'is_active') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
