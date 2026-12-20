<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\modules\wbs\models\Epsnew;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model app\modules\engineering\models\Train */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="train-form">

        <?php $form = ActiveForm::begin([
        'action' => ['/engineering/train/create'],  // <-- specify the action
        'method' => 'post',
    ]); ?>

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
            <?= $form->field($model, 'train_name')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'description')->textarea(['rows' => 1, 'placeholder' => 'Description ...']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 text-right">
            <div class="form-group">
                <?= Html::submitButton(
                    '<i class="fa fa-plus"></i> Create', 
                    [
                        'class' => 'btn btn-success',
                    ]
                ) ?>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>

</div>