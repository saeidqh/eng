<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\modules\wbs\models\Epsnew;
use app\modules\engineering\models\Discipline;

/* @var $this yii\web\View */
/* @var $model app\modules\engineering\models\Discipline */
/* @var $form yii\widgets\ActiveForm */

$isAdmin = Discipline::isAdmin();
?>

<div class="discipline-form">

    <?php $form = ActiveForm::begin([
        'action' => ['/engineering/discipline/create'],
        'method' => 'post',
    ]); ?>

    <div class="row">
        <!-- ========== Project Field ========== -->
        <div class="col-md-4">
            <?php if ($isAdmin): ?>
                <!-- Admin: Dropdown -->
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
            <?php else: ?>
                <!-- Regular User: Display Only -->
                <?php 
                $projectTitle = '-';
                if ($model->project_id) {
                    $project = Epsnew::findOne($model->project_id);
                    $projectTitle = $project ? $project->EPSTitle : '-';
                }
                ?>
                <div class="form-group">
                    <label class="control-label">Project</label>
                    <?= Html::textInput('', $projectTitle, [
                        'class' => 'form-control',
                        'disabled' => true,
                    ]) ?>
                    <?= Html::hiddenInput('Discipline[project_id]', $model->project_id) ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- ========== Discipline Name Field ========== -->
        <div class="col-md-4">
            <?= $form->field($model, 'discipline_name')->textInput(['maxlength' => true, 'placeholder' => 'Enter Discipline Name...']) ?>
        </div>

        <!-- ========== Abbreviation Code Field ========== -->
        <div class="col-md-4">
            <?= $form->field($model, 'abbreviation')->textInput(['maxlength' => true, 'placeholder' => 'e.g. CIV, ELE, ...']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <?= $form->field($model, 'description')->textarea(['rows' => 2, 'placeholder' => 'Description ...']) ?>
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