<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\modules\wbs\models\Epsnew;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model app\modules\engineering\models\Poi */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="poi-form">

    <?php $form = ActiveForm::begin([
        'action' => ['/engineering/poi/create'],
        'method' => 'post',
    ]); ?>

    <!-- Row 1: Project, Name, Description -->
    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'project_id')->widget(Select2::className(), [
                'data' => ArrayHelper::map(
                    Epsnew::find()
                        ->where(['EPSType' => 'Project'])
                        ->andWhere(['isActive' => 'active'])
                        ->orderBy(['EPSTitle' => SORT_ASC])
                        ->all(),
                    'EPSID',
                    'EPSTitle'
                ),
                'options' => [
                    'placeholder' => 'Select Project ...',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                ],
            ]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'poi_name')->textInput(['maxlength' => true, 'placeholder' => 'e.g. For Approval, For Review ...']) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'description')->textarea(['rows' => 1, 'placeholder' => 'Description ...']) ?>
        </div>
    </div>

    <!-- Row 2: Progress Percentages -->
    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'approve_progress')->textInput([
                'maxlength' => true, 
                'placeholder' => 'e.g. 100',
                'type' => 'number',
                'step' => '0.01',
                'min' => '0',
                'max' => '100',
            ])->label('Approval Progress (%)') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'approve_with_note_progress')->textInput([
                'maxlength' => true, 
                'placeholder' => 'e.g. 80',
                'type' => 'number',
                'step' => '0.01',
                'min' => '0',
                'max' => '100',
            ])->label('Approval with Note Progress (%)') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'rejected_progress')->textInput([
                'maxlength' => true, 
                'placeholder' => 'e.g. 0',
                'type' => 'number',
                'step' => '0.01',
                'min' => '0',
                'max' => '100',
            ])->label('Rejected Progress (%)') ?>
        </div>
    </div>

    <!-- Row 3: More Progress Percentages -->
    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'commented_progress')->textInput([
                'maxlength' => true, 
                'placeholder' => 'e.g. 50',
                'type' => 'number',
                'step' => '0.01',
                'min' => '0',
                'max' => '100',
            ])->label('Commented Progress (%)') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'stamped_as_afc_progress')->textInput([
                'maxlength' => true, 
                'placeholder' => 'e.g. 100',
                'type' => 'number',
                'step' => '0.01',
                'min' => '0',
                'max' => '100',
            ])->label('AFC Progress (%)') ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'is_active')->dropDownList([
                1 => 'Active',
                0 => 'Inactive',
            ], [
                'prompt' => 'Select Status ...',
            ]) ?>
        </div>
    </div>

    <!-- Submit Button -->
    <div class="row">
        <div class="col-md-12 text-right">
            <div class="form-group">
                <?= Html::submitButton(
                    $model->isNewRecord ? '<i class="fa fa-plus"></i> Create' : '<i class="fa fa-edit"></i> Update', 
                    [
                        'class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary',
                    ]
                ) ?>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>