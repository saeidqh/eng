<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $task app\modules\engineering\models\ReviewTask */
?>

<div class="force-reply-form">

    <?php $form = ActiveForm::begin([
        'id' => 'force-reply-form',
        'action' => ['/engineering/working-list/force-reply'],
        'method' => 'post',
        'options' => ['data-pjax' => '1'],
    ]); ?>

    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-warning">
                <i class="fa fa-exclamation-triangle"></i>
                شما در حال اجبار به پاسخ برای کاربر 
                <strong><?= Html::encode($task->receiver->FirstName . ' ' . $task->receiver->LastName) ?></strong>
                هستید.
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <?= Html::hiddenInput('task_id', $task->task_id) ?>
            
            <?= $form->field($task, 'force_reason')->textarea([
                'rows' => 3,
                'placeholder' => 'دلیل اجبار به پاسخ را وارد کنید ...',
                'class' => 'form-control',
            ])->label('دلیل اجبار') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 text-right">
            <div class="form-group">
                <?= Html::submitButton('<i class="fa fa-check"></i> تایید اجبار', [
                    'class' => 'btn btn-danger',
                ]) ?>
                <?= Html::button('انصراف', [
                    'class' => 'btn btn-default',
                    'onclick' => '$("#force-reply-modal").modal("hide");',
                ]) ?>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>