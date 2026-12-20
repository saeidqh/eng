<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $task app\modules\engineering\models\ReviewTask */
?>

<div class="reply-form">

    <?php $form = ActiveForm::begin([
        'id' => 'reply-form',
        'action' => ['/engineering/working-list/submit-reply'],
        'method' => 'post',
        'options' => ['data-pjax' => '1'],
    ]); ?>

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-info-circle"></i> اطلاعات مدرک
                </div>
                <div class="panel-body">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width:150px;">شماره مدرک</th>
                            <td><?= $task->review->revision->mdr->doc_number ?></td>
                        </tr>
                        <tr>
                            <th>عنوان</th>
                            <td><?= $task->review->revision->mdr->description ?></td>
                        </tr>
                        <tr>
                            <th>رویژن</th>
                            <td>Rev<?= $task->review->revision->revision_no ?></td>
                        </tr>
                        <tr>
                            <th>فرستنده</th>
                            <td><?= $task->review->created_by ?></td>
                        </tr>
                        <tr>
                            <th>پیام</th>
                            <td><?= $task->comment ?: 'بدون پیام' ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <?= Html::hiddenInput('task_id', $task->task_id) ?>
            
            <?= $form->field($task, 'reply_text')->textarea([
                'rows' => 4,
                'placeholder' => 'پاسخ خود را وارد کنید ...',
            ])->label('پاسخ شما') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($task, 'reply_status')->dropDownList([
                'approved' => 'تایید ✅',
                'commented' => 'با نظر ✏️',
                'rejected' => 'رد ❌',
            ], [
                'prompt' => 'انتخاب وضعیت ...',
            ])->label('وضعیت پاسخ') ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($task, 'attachment_file')->fileInput([
                'accept' => '.pdf,.doc,.docx,.xlsx,.jpg,.png,.zip',
            ])->label('فایل پیوست') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 text-right">
            <div class="form-group">
                <?= Html::submitButton('<i class="fa fa-send"></i> ارسال پاسخ', [
                    'class' => 'btn btn-success',
                ]) ?>
                <?= Html::button('انصراف', [
                    'class' => 'btn btn-default',
                    'onclick' => '$("#reply-modal").modal("hide");',
                ]) ?>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>