<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $revision app\modules\engineering\models\Revision */
/* @var $tasks array */
?>

<div class="review-status">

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
                            <td><?= $revision->mdr->doc_number ?></td>
                        </tr>
                        <tr>
                            <th>عنوان</th>
                            <td><?= $revision->mdr->description ?></td>
                        </tr>
                        <tr>
                            <th>رویژن</th>
                            <td>Rev<?= $revision->revision_no ?></td>
                        </tr>
                        <tr>
                            <th>وضعیت</th>
                            <td><?= $revision->status ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-users"></i> وضعیت کاربران
                </div>
                <div class="panel-body">
                    <?php if (empty($tasks)): ?>
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> هیچ Collaborate ای برای این مدرک ارسال نشده است.
                        </div>
                    <?php else: ?>
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>کاربر</th>
                                    <th>وضعیت</th>
                                    <th>تاریخ پاسخ</th>
                                    <th>عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tasks as $index => $task): ?>
                                    <tr>
<td>
    <?= $task->receiver
        ? Html::encode($task->receiver->FirstName . ' ' . $task->receiver->LastName)
        : '-' ?>
</td>
                                            <?php
                                            $statusLabels = [
                                                'pending' => 'در انتظار پاسخ',
                                                'replied' => 'پاسخ داده شده',
                                                'force_completed' => 'اجبار به پاسخ',
                                            ];
                                            $statusColors = [
                                                'pending' => 'label label-warning',
                                                'replied' => 'label label-success',
                                                'force_completed' => 'label label-danger',
                                            ];
                                            $status = $statusLabels[$task->status] ?? $task->status;
                                            $color = $statusColors[$task->status] ?? 'label label-default';
                                            echo '<span class="' . $color . '">' . $status . '</span>';
                                            ?>
                                        </td>
                                        <td>
                                            <?= $task->reply_date ? Yii::$app->formatter->asDatetime($task->reply_date) : '-' ?>
                                        </td>
<td>
    <?php if ($task->status == 'pending'): ?>
        <?= Html::a('<i class="fa fa-exclamation-triangle"></i> Force Reply', '#', [
            'class' => 'btn btn-danger btn-sm',
            'onclick' => 'showForceReply(' . $task->task_id . '); return false;',
            'title' => 'اجبار به پاسخ',
        ]) ?>
    <?php else: ?>
        <?= Html::a('<i class="fa fa-eye"></i> جزئیات', '#', [
            'class' => 'btn btn-info btn-sm',
            'onclick' => 'showTaskDetail(' . $task->task_id . '); return false;',
            'title' => 'مشاهده جزئیات پاسخ',
        ]) ?>
    <?php endif; ?>
</td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- مودال Force Reply -->
<?php
\yii\bootstrap\Modal::begin([
    'id' => 'force-reply-modal',
    'header' => '<h4>Force Reply</h4>',
    'size' => \yii\bootstrap\Modal::SIZE_DEFAULT,
    'clientOptions' => [
        'backdrop' => 'static',
        'keyboard' => false,
    ],
]);
Pjax::begin([
    'id' => 'force-reply-pjax',
    'timeout' => false,
]);
Pjax::end();
\yii\bootstrap\Modal::end();
?>
<!-- ============================================ -->
<!-- مودال جزئیات Task -->
<!-- ============================================ -->
<?php
\yii\bootstrap\Modal::begin([
    'id' => 'task-detail-modal',
    'header' => '<h4>جزئیات پاسخ</h4>',
    'size' => \yii\bootstrap\Modal::SIZE_LARGE,
    'clientOptions' => [
        'backdrop' => 'static',
        'keyboard' => false,
    ],
]);
Pjax::begin([
    'id' => 'task-detail-pjax',
    'timeout' => false,
]);
Pjax::end();
\yii\bootstrap\Modal::end();
?>

<!-- جاوااسکریپت -->
<script>
function showForceReply(taskId) {
    var url = '<?= Yii::$app->urlManager->createUrl(['/engineering/working-list/force-reply-modal']) ?>&taskId=' + taskId;
    $.pjax.reload({
        container: '#force-reply-pjax',
        url: url,
        timeout: false,
        push: false,
        replace: false,
    });
    $('#force-reply-modal').modal('show');
}

// بعد از ارسال Force Reply
$(document).on('pjax:success', '#force-reply-pjax', function(event, data) {
    try {
        var response = JSON.parse(data);
        if (response.success) {
            $('#force-reply-modal').modal('hide');
            location.reload();
        }
    } catch(e) {
        console.log('Form returned with errors');
    }
});
function showTaskDetail(taskId) {
    var url = '<?= Yii::$app->urlManager->createUrl(['/engineering/working-list/task-detail']) ?>&taskId=' + taskId;
    $.pjax.reload({
        container: '#task-detail-pjax',
        url: url,
        timeout: false,
        push: false,
        replace: false,
    });
    $('#task-detail-modal').modal('show');
}
</script>