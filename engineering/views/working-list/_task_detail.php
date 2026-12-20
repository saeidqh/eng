<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $task app\modules\engineering\models\Task */
/* @var $attachments array */
?>

<div class="task-detail">

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <i class="fa fa-info-circle"></i> اطلاعات کاربر
                </div>
                <div class="panel-body">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width:150px;">کاربر</th>
                            <td>
                                <?php if ($task->receiver): ?>
                                    <?= Html::encode($task->receiver->FirstName . ' ' . $task->receiver->LastName) ?>
                                <?php else: ?>
                                    کاربر ناشناس
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>وضعیت</th>
                            <td>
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
                        </tr>
                        <tr>
                            <th>تاریخ پاسخ</th>
                            <td><?= $task->reply_date ? Yii::$app->formatter->asDatetime($task->reply_date) : '-' ?></td>
                        </tr>
                        <?php if ($task->force_reply): ?>
                            <tr>
                                <th>دلیل اجبار</th>
                                <td><?= Html::encode($task->force_reason) ?></td>
                            </tr>
                            <tr>
                                <th>اجبار کننده</th>
                                <td>
                                    <?php
                                    if ($task->force_by) {
                                        $forcer = \app\modules\account\models\User::findOne($task->force_by);
                                        echo $forcer ? Html::encode($forcer->FirstName . ' ' . $forcer->LastName) : 'کاربر ' . $task->force_by;
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- پیام کاربر -->
    <!-- ============================================ -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-comment"></i> پیام کاربر
                </div>
                <div class="panel-body">
                    <?php if ($task->reply_text): ?>
                        <div class="well" style="background:#f9f9f9; white-space:pre-wrap;">
                            <?= Html::encode($task->reply_text) ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> کاربر هیچ پیامی ارسال نکرده است.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- فایل‌های پیوست -->
    <!-- ============================================ -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-paperclip"></i> فایل‌های پیوست (<?= count($attachments) ?>)
                </div>
                <div class="panel-body">
                    <?php if (empty($attachments)): ?>
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> هیچ فایلی توسط کاربر ارسال نشده است.
                        </div>
                    <?php else: ?>
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>نام فایل</th>
                                    <th>حجم</th>
                                    <th>تاریخ آپلود</th>
                                    <th>عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($attachments as $index => $attachment): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td>
                                            <i class="fa fa-file"></i> 
                                            <?= Html::encode($attachment->file_name) ?>
                                        </td>
                                        <td><?= $attachment->getFileSizeLabel() ?></td>
                                        <td><?= Yii::$app->formatter->asDatetime($attachment->created_at) ?></td>
                                        <td>
                                            <?= Html::a(
                                                '<i class="fa fa-download"></i> دانلود',
                                                ['/engineering/working-list/download-attachment', 'id' => $attachment->attachment_id],
                                                [
                                                    'class' => 'btn btn-primary btn-sm',
                                                    'target' => '_blank',
                                                ]
                                            ) ?>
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

    <div class="row">
        <div class="col-md-12 text-right">
            <?= Html::button('بستن', [
                'class' => 'btn btn-default',
                'onclick' => '$("#task-detail-modal").modal("hide");',
            ]) ?>
        </div>
    </div>

</div>