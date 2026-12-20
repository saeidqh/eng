<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\modules\wbs\models\Epsnew;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model app\modules\engineering\models\Status */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="status-form">

    <?php $form = ActiveForm::begin([
        'action' => ['/engineering/status/create'],
        'method' => 'post',
    ]); ?>

    <div class="row">
        <div class="col-md-3">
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
        <div class="col-md-3">
            <?= $form->field($model, 'status_name')->textInput(['maxlength' => true, 'placeholder' => 'e.g. Draft, Approved, AFC ...']) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'description')->textarea(['rows' => 1, 'placeholder' => 'Description ...']) ?>
        </div>
           <div class="col-md-3">
            <?= $form->field($model, 'is_active')->dropDownList([
                1 => 'Active',
                0 => 'Inactive',
            ], [
                'prompt' => 'Select Status ...',
            ]) ?>
        </div>
    </div>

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