<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use app\modules\engineering\models\Workflow;
use app\modules\engineering\models\WorkflowProgressMap;

/* @var $this yii\web\View */
/* @var $model app\modules\engineering\models\WorkflowProgressMap */
/* @var $form yii\widgets\ActiveForm */

$flowList = ArrayHelper::map(
    Workflow::find()->orderBy(['type' => SORT_ASC, 'step_order' => SORT_ASC])->all(),
    'flow_id',
    function ($model) {
        return $model->type . ' - ' . $model->flow_code . ' (' . $model->description . ')';
    }
);
?>

<div class="workflow-progress-map-form">

    <?php $form = ActiveForm::begin([
        'action' => $model->isNewRecord
            ? ['/engineering/workflow-progress-map/list']
            : ['/engineering/workflow-progress-map/update', 'id' => $model->id],
    ]); ?>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'project_id')->widget(Select2::class, [
                'data' => WorkflowProgressMap::getProjectList(),
                'options' => ['placeholder' => 'پروژه را انتخاب کنید...'],
                'pluginOptions' => ['allowClear' => true],
            ]) ?>
        </div>

        <div class="col-md-4">
            <?= $form->field($model, 'contract_level')->dropDownList(
                WorkflowProgressMap::getContractLevelList(),
                ['prompt' => 'سطح قرارداد را انتخاب کنید...']
            ) ?>
        </div>

        <div class="col-md-4">
            <?= $form->field($model, 'flow_id')->widget(Select2::class, [
                'data' => $flowList,
                'options' => ['placeholder' => 'مرحله گردش کار را انتخاب کنید...'],
                'pluginOptions' => ['allowClear' => true],
            ]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'progress_percent')->textInput([
                'type' => 'number',
                'step' => '0.01',
                'min' => 0,
                'max' => 100,
            ]) ?>
        </div>

        <div class="col-md-4">
            <?= $form->field($model, 'is_active')->dropDownList(
                WorkflowProgressMap::getActiveStatusList()
            ) ?>
        </div>
    </div>

    <div class="form-group">
        <?= Html::submitButton(
            $model->isNewRecord ? 'ثبت' : 'ویرایش',
            ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
        ) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>