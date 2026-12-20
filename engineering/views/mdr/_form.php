<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\modules\wbs\models\Epsnew;
use app\modules\engineering\models\Area;
use app\modules\engineering\models\Train;
use app\modules\engineering\models\Discipline;
use app\modules\engineering\models\Status;
use kartik\select2\Select2;
use kartik\date\DatePicker;

/* @var $this yii\web\View */
/* @var $model app\modules\engineering\models\Mdr */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="mdr-form">

    <?php $form = ActiveForm::begin([
        'action' => ['/engineering/mdr/create'],
        'method' => 'post',
        'options' => [
            'data-pjax' => '1',
            'enctype' => 'multipart/form-data',
        ],
    ]); ?>

    <!-- ============================================================ -->
    <!-- Row 1: Project, Document Number, Document Type -->
    <!-- ============================================================ -->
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
                    'id' => 'mdr-project-id',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                ],
            ]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'doc_number')->textInput(['maxlength' => true, 'placeholder' => 'e.g. SPGP-100-P-001']) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'doc_type')->textInput(['maxlength' => true, 'placeholder' => 'e.g. P&ID, GA, ...']) ?>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- Row 2: Document Description -->
    <!-- ============================================================ -->
    <div class="row">
        <div class="col-md-12">
            <?= $form->field($model, 'description')->textarea(['rows' => 2, 'placeholder' => 'Complete Document Description ...']) ?>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- Row 3: Area, Train -->
    <!-- ============================================================ -->
    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'area')->widget(Select2::className(), [
                'data' => ArrayHelper::map(
                    Area::find()
                        ->orderBy(['area_name' => SORT_ASC])
                        ->all(),
                    'area_name',
                    'area_name'
                ),
                'options' => [
                    'placeholder' => 'Select Area ...',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                ],
            ]) ?>
        </div>

        <div class="col-md-4">
            <?= $form->field($model, 'train')->widget(Select2::className(), [
                'data' => ArrayHelper::map(
                    Train::find()
                        ->orderBy(['train_name' => SORT_ASC])
                        ->all(),
                    'train_name',
                    'train_name'
                ),
                'options' => [
                    'placeholder' => 'Select Train ...',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                ],
            ]) ?>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- Row 4: Discipline, Revision Type (Dropdown), Current Status -->
    <!-- ============================================================ -->
    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'discipline')->widget(Select2::className(), [
                'data' => ArrayHelper::map(
                    Discipline::find()
                        ->orderBy(['discipline_name' => SORT_ASC])
                        ->all(),
                    'discipline_name',
                    'discipline_name'
                ),
                'options' => [
                    'placeholder' => 'Select Discipline ...',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                ],
            ]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'revision_type')->dropDownList([
                'numeric' => 'Numeric',
                'alphabet' => 'Alphabet',
            ], [
                'prompt' => 'Select Revision Type ...',
            ]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'current_status')->widget(Select2::className(), [
                'data' => ArrayHelper::map(
                    Status::find()
                        ->orderBy(['status_name' => SORT_ASC])
                        ->all(),
                    'status_name',
                    'status_name'
                ),
                'options' => [
                    'placeholder' => 'Select Status ...',
                ],
                'pluginOptions' => [
                    'allowClear' => true,
                ],
            ]) ?>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- Row 5: Weight, Man Hours -->
    <!-- ============================================================ -->
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'weight')->textInput(['type' => 'number', 'step' => '0.01', 'placeholder' => 'Weight']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'man_hours')->textInput(['type' => 'number', 'step' => '0.01', 'placeholder' => 'Man Hours']) ?>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- Row 6: Dates -->
    <!-- ============================================================ -->
    <div class="row">
        <div class="col-md-3">
            <?= $form->field($model, 'first_rtv')->widget(DatePicker::className(), [
                'options' => ['placeholder' => 'First RTV Date'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd',
                ],
            ]) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'final_rtv')->widget(DatePicker::className(), [
                'options' => ['placeholder' => 'Final RTV Date'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd',
                ],
            ]) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'first_issue_date')->widget(DatePicker::className(), [
                'options' => ['placeholder' => 'First Issue Date'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd',
                ],
            ]) ?>
        </div>
        <div class="col-md-3">
            <?= $form->field($model, 'final_issue_date')->widget(DatePicker::className(), [
                'options' => ['placeholder' => 'Final Issue Date'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd',
                ],
            ]) ?>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- Row 7: Material Date & Remarks -->
    <!-- ============================================================ -->
    <div class="row">
        <div class="col-md-3">
            <?= $form->field($model, 'material_date')->widget(DatePicker::className(), [
                'options' => ['placeholder' => 'Material Required Date'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd',
                ],
            ]) ?>
        </div>
        <div class="col-md-9">
            <?= $form->field($model, 'remark')->textarea(['rows' => 2, 'placeholder' => 'Remarks ...']) ?>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- Row 8: Hold Descriptions -->
    <!-- ============================================================ -->
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'hold_in_first_description')->textarea(['rows' => 2, 'placeholder' => 'First Hold Description ...']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'hold_in_final_description')->textarea(['rows' => 2, 'placeholder' => 'Final Hold Description ...']) ?>
        </div>
    </div>

    <!-- ============================================================ -->
    <!-- Submit Button -->
    <!-- ============================================================ -->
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