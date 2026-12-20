<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\Pjax;
use app\modules\engineering\models\Revision;

/* @var $this yii\web\View */
/* @var $mdrs array */
/* @var $tasks array */

$this->title = 'Working List';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="working-list">

    <div class="row">
        <div class="col-md-12">
            <h1><?= Html::encode($this->title) ?></h1>
        </div>
    </div>

<!-- ============================================ -->
<!-- کارتابل من (My Tasks) -->
<!-- ============================================ -->
<div class="panel panel-info">
    <div class="panel-heading">
        <i class="fa fa-inbox"></i> کارتابل من (<?= count($tasks) ?>)
    </div>
    <div class="panel-body">
        <?php if (empty($tasks)): ?>
            <div class="alert alert-success">
                <i class="fa fa-check-circle"></i> هیچ وظیفه‌ای برای شما وجود ندارد.
            </div>
        <?php else: ?>
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>شماره مدرک</th>
                        <th>عنوان</th>
                        <th>از</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $index => $task): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= Html::encode($task->review->revision->mdr->doc_number) ?></td>
                            <td><?= Html::encode($task->review->revision->mdr->description) ?></td>
                            <td>
                                <?php
                                // نمایش نام و نام خانوادگی به جای ID
                                if ($task->review->creator) {
                                    echo Html::encode($task->review->creator->FirstName . ' ' . $task->review->creator->LastName);
                                } else {
                                    echo 'کاربر ' . $task->review->created_by;
                                }
                                ?>
                            </td>
                            <td>
                                <span class="label label-warning">در انتظار پاسخ</span>
                            </td>
                            <td>
                                <?= Html::a('<i class="fa fa-pencil"></i> پاسخ', '#', [
                                    'class' => 'btn btn-primary btn-sm',
                                    'onclick' => 'showReply(' . $task->task_id . '); return false;',
                                ]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
    <!-- ============================================ -->
    <!-- مدارک من (My Documents) -->
    <!-- ============================================ -->
    <div class="panel panel-default">
        <div class="panel-heading">
            <i class="fa fa-file"></i> مدارک من (<?= count($mdrs) ?>)
        </div>
        <div class="panel-body">
            <?php if (empty($mdrs)): ?>
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> شما هیچ مدرکی ندارید.
                    <br>
                    <?= Html::a('ایجاد مدرک جدید', ['/engineering/mdr/create'], ['class' => 'btn btn-success btn-sm']) ?>
                </div>
            
            <?php else: ?>
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>شماره مدرک</th>
                            <th>عنوان</th>
                            <th>دیسیپلین</th>
                            <th>آخرین رویژن</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($mdrs as $index => $mdr): ?>
                            <?php
                            // دریافت آخرین رویژن
                            $lastRevision = Revision::find()
                                ->where(['mdr_id' => $mdr->mdr_id])
                                ->orderBy(['revision_no' => SORT_DESC])
                                ->one();
                            
                            // بررسی وضعیت Collaborate برای نمایش Transmittal
                            $canTransmittal = false;
                            $reviewStatus = 'بدون Collaborate';
                            $reviewStatusClass = 'label label-default';
                            
                            if ($lastRevision) {
                                // بررسی وجود Review
                                $reviews = $lastRevision->getReviews()->all();
                                if (!empty($reviews)) {
                                    $hasOpen = false;
                                    $hasCompleted = false;
                                    foreach ($reviews as $review) {
                                        if ($review->status == 'open') {
                                            $hasOpen = true;
                                        }
                                        if ($review->status == 'completed') {
                                            $hasCompleted = true;
                                        }
                                    }
                                    
                                    if ($hasCompleted) {
                                        $canTransmittal = true;
                                        $reviewStatus = 'تکمیل شده';
                                        $reviewStatusClass = 'label label-success';
                                    } elseif ($hasOpen) {
                                        $reviewStatus = 'در حال بررسی';
                                        $reviewStatusClass = 'label label-info';
                                    }
                                }
                            }
                            ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= Html::encode($mdr->doc_number) ?></td>
                                <td><?= Html::encode($mdr->description) ?></td>
                                <td><?= Html::encode($mdr->discipline) ?></td>
                                <td>
                                    <?php if ($lastRevision): ?>
                                        Rev<?= $lastRevision->revision_no ?>
                                    <?php else: ?>
                                        <span class="label label-default">بدون رویژن</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    if ($lastRevision) {
                                        $statusLabels = [
                                            'draft' => 'پیش‌نویس',
                                            'under_review' => 'در حال بررسی',
                                            'ready_for_dcc' => 'آماده برای DCC',
                                            'transmitted' => 'ارسال شده',
                                            'approved' => 'تایید شده',
                                            'rejected' => 'رد شده',
                                            'afc' => 'قابل اجرا',
                                        ];
                                        $statusColors = [
                                            'draft' => 'label label-default',
                                            'under_review' => 'label label-info',
                                            'ready_for_dcc' => 'label label-primary',
                                            'transmitted' => 'label label-warning',
                                            'approved' => 'label label-success',
                                            'rejected' => 'label label-danger',
                                            'afc' => 'label label-success',
                                        ];
                                        $status = $statusLabels[$lastRevision->status] ?? $lastRevision->status;
                                        $color = $statusColors[$lastRevision->status] ?? 'label label-default';
                                        echo '<span class="' . $color . '">' . $status . '</span>';
                                    } else {
                                        echo '<span class="label label-default">بدون رویژن</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <!-- ====== ستون عملیات ====== -->
                                    <div class="btn-group" style="display:flex; gap:5px; flex-wrap:wrap;">
                                        
                                        <!-- ====== دکمه Collaborate (همیشه نمایش داده می‌شود) ====== -->
                                        <?php if ($lastRevision): ?>
                                            <?= Html::a('<i class="fa fa-users"></i> Collaborate', '#', [
                                                'class' => 'btn btn-success btn-sm',
                                                'onclick' => 'showCollaborate(' . $lastRevision->revision_id . '); return false;',
                                                'title' => 'ارسال برای همکاری',
                                            ]) ?>
                                        <?php else: ?>
                                            <?= Html::a('<i class="fa fa-users"></i> Collaborate', '#', [
                                                'class' => 'btn btn-success btn-sm',
                                                'onclick' => 'showCollaborateAuto(' . $mdr->mdr_id . '); return false;',
                                                'title' => 'ایجاد رویژن و ارسال برای همکاری',
                                            ]) ?>
                                        <?php endif; ?>
                                        <!-- دکمه وضعیت Collaborate -->
<?= Html::a('<i class="fa fa-list"></i> وضعیت دستگردانی', '#', [
    'class' => 'btn btn-info btn-sm',
    'onclick' => 'showReviewStatus(' . ($lastRevision ? $lastRevision->revision_id : $mdr->mdr_id) . '); return false;',
    'title' => 'مشاهده وضعیت Collaborate',
]) ?>
                                        <!-- ====== دکمه وضعیت ترانسمیتال ====== -->
<?= Html::a('<i class="fa fa-road"></i> وضعیت ترانسمیتال', '#', [
    'class' => 'btn btn-warning btn-sm',
    'onclick' => 'showTransmittalStatus(' . ($lastRevision ? $lastRevision->revision_id : $mdr->mdr_id) . ', ' . ($lastRevision ? 'true' : 'false') . '); return false;',
    'title' => 'مشاهده وضعیت ترانسمیتال و گردش کار',
]) ?>

                                        <!-- ====== وضعیت Collaborate ====== -->
                                        <span class="<?= $reviewStatusClass ?>" style="padding:5px 10px; border-radius:3px; display:inline-block; font-size:11px;">
                                            <i class="fa fa-info-circle"></i> <?= $reviewStatus ?>
                                        </span>

                                        <!-- ====== دکمه Transmittal (فقط در صورت کامل بودن Collaborate) ====== -->
                                        <?php if ($canTransmittal): ?>
                                            <?php if ($lastRevision): ?>
                                                <?= Html::a('<i class="fa fa-send"></i> Transmittal', '#', [
                                                    'class' => 'btn btn-primary btn-sm',
                                                    'onclick' => 'showTransmittal(' . $lastRevision->revision_id . '); return false;',
                                                    'title' => 'ارسال ترانسمیتال',
                                                ]) ?>
                                            <?php else: ?>
                                                <?= Html::a('<i class="fa fa-send"></i> Transmittal', '#', [
                                                    'class' => 'btn btn-primary btn-sm',
                                                    'onclick' => 'showTransmittalAuto(' . $mdr->mdr_id . '); return false;',
                                                    'title' => 'ایجاد رویژن و ارسال ترانسمیتال',
                                                ]) ?>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted" style="font-size:10px; padding:5px; display:inline-block;">
                                                <i class="fa fa-clock-o"></i> 
                                                <?= $lastRevision ? 'در انتظار تکمیل Collaborate' : 'ابتدا Collaborate کنید' ?>
                                            </span>
                                        <?php endif; ?>
                                        
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- ============================================ -->
<!-- مودال Collaborate -->
<!-- ============================================ -->
<?php
\yii\bootstrap\Modal::begin([
    'id' => 'collaborate-modal',
    'header' => '<h4>Collaborate</h4>',
    'size' => \yii\bootstrap\Modal::SIZE_LARGE,
    'clientOptions' => [
        'backdrop' => 'static',
        'keyboard' => false,
    ],
]);
Pjax::begin([
    'id' => 'collaborate-pjax',
    'timeout' => false,
]);
Pjax::end();
\yii\bootstrap\Modal::end();
?>

<!-- ============================================ -->
<!-- مودال Reply -->
<!-- ============================================ -->
<?php
\yii\bootstrap\Modal::begin([
    'id' => 'reply-modal',
    'header' => '<h4>پاسخ به Collaborate</h4>',
    'size' => \yii\bootstrap\Modal::SIZE_DEFAULT,
    'clientOptions' => [
        'backdrop' => 'static',
        'keyboard' => false,
    ],
]);
Pjax::begin([
    'id' => 'reply-pjax',
    'timeout' => false,
]);
Pjax::end();
\yii\bootstrap\Modal::end();
?>

<!-- ============================================ -->
<!-- مودال Transmittal -->
<!-- ============================================ -->
<?php
\yii\bootstrap\Modal::begin([
    'id' => 'transmittal-modal',
    'header' => '<h4>Transmittal</h4>',
    'size' => \yii\bootstrap\Modal::SIZE_LARGE,
    'clientOptions' => [
        'backdrop' => 'static',
        'keyboard' => false,
    ],
]);
Pjax::begin([
    'id' => 'transmittal-pjax',
    'timeout' => false,
]);
Pjax::end();
\yii\bootstrap\Modal::end();
?>
<!-- مودال وضعیت Collaborate -->
<?php
\yii\bootstrap\Modal::begin([
    'id' => 'review-status-modal',
    'header' => '<h4>وضعیت Collaborate</h4>',
    'size' => \yii\bootstrap\Modal::SIZE_LARGE,
    'clientOptions' => [
        'backdrop' => 'static',
        'keyboard' => false,
    ],
]);
Pjax::begin([
    'id' => 'review-status-pjax',
    'timeout' => false,
]);
Pjax::end();
\yii\bootstrap\Modal::end();
?>
<!-- ============================================ -->
<!-- مودال وضعیت ترانسمیتال -->
<!-- ============================================ -->
<?php
\yii\bootstrap\Modal::begin([
    'id' => 'transmittal-status-modal',
    'header' => '<h4>وضعیت ترانسمیتال و گردش کار</h4>',
    'size' => \yii\bootstrap\Modal::SIZE_LARGE,
    'clientOptions' => [
        'backdrop' => 'static',
        'keyboard' => false,
    ],
]);
Pjax::begin([
    'id' => 'transmittal-status-pjax',
    'timeout' => false,
]);
Pjax::end();
\yii\bootstrap\Modal::end();
?>

<!-- ============================================ -->
<!-- جاوااسکریپت -->
<!-- ============================================ -->
<script>
function showCollaborate(revisionId) {
    var url = '<?= Yii::$app->urlManager->createUrl(['/engineering/working-list/collaborate']) ?>' + '&revisionId=' + revisionId;
    $.pjax.reload({
        container: '#collaborate-pjax',
        url: url,
        timeout: false,
        push: false,
        replace: false,
    });
    $('#collaborate-modal').modal('show');
}

function showCollaborateAuto(mdrId) {
    var url = '<?= Yii::$app->urlManager->createUrl(['/engineering/working-list/collaborate-auto']) ?>' + '&mdrId=' + mdrId;
    $.pjax.reload({
        container: '#collaborate-pjax',
        url: url,
        timeout: false,
        push: false,
        replace: false,
    });
    $('#collaborate-modal').modal('show');
}

function showReply(taskId) {
    var url = '<?= Yii::$app->urlManager->createUrl(['/engineering/working-list/reply']) ?>' + '&taskId=' + taskId;
    $.pjax.reload({
        container: '#reply-pjax',
        url: url,
        timeout: false,
        push: false,
        replace: false,
    });
    $('#reply-modal').modal('show');
}

function showTransmittal(revisionId) {
    var url = '<?= Yii::$app->urlManager->createUrl(['/engineering/working-list/transmittal']) ?>' + '&revisionId=' + revisionId;
    $.pjax.reload({
        container: '#transmittal-pjax',
        url: url,
        timeout: false,
        push: false,
        replace: false,
    });
    $('#transmittal-modal').modal('show');
}

function showTransmittalAuto(mdrId) {
    var url = '<?= Yii::$app->urlManager->createUrl(['/engineering/working-list/transmittal-auto']) ?>' + '&mdrId=' + mdrId;
    $.pjax.reload({
        container: '#transmittal-pjax',
        url: url,
        timeout: false,
        push: false,
        replace: false,
    });
    $('#transmittal-modal').modal('show');
}

// =============================================
// فقط بعد از ارسال موفق فرم، مودال را ببند
// =============================================

// برای بسته شدن مودال Collaborate بعد از ارسال
$(document).on('pjax:success', '#collaborate-pjax', function(event, data) {
    try {
        var response = JSON.parse(data);
        if (response.success) {
            $('#collaborate-modal').modal('hide');
            location.reload();
        }
    } catch(e) {
        // اگر پاسخ JSON نبود، یعنی فرم با خطا برگشته، مودال را نبند
        console.log('Form returned with errors or is not JSON');
    }
});

// برای بسته شدن مودال Reply بعد از ارسال
$(document).on('pjax:success', '#reply-pjax', function(event, data) {
    try {
        var response = JSON.parse(data);
        if (response.success) {
            $('#reply-modal').modal('hide');
            location.reload();
        }
    } catch(e) {
        console.log('Form returned with errors or is not JSON');
    }
});

// برای بسته شدن مودال Transmittal بعد از ارسال
$(document).on('pjax:success', '#transmittal-pjax', function(event, data) {
    try {
        var response = JSON.parse(data);
        if (response.success) {
            $('#transmittal-modal').modal('hide');
            location.reload();
        }
    } catch(e) {
        console.log('Form returned with errors or is not JSON');
    }
});
function showReviewStatus(revisionId) {
    var url = '<?= Yii::$app->urlManager->createUrl(['/engineering/working-list/review-status']) ?>&revisionId=' + revisionId;
    $.pjax.reload({
        container: '#review-status-pjax',
        url: url,
        timeout: false,
        push: false,
        replace: false,
    });
    $('#review-status-modal').modal('show');
}
function showTransmittalStatus(id, hasRevision) {
    var url;
    if (hasRevision) {
        url = '<?= Yii::$app->urlManager->createUrl(['/engineering/working-list/transmittal-status']) ?>&revisionId=' + id;
    } else {
        url = '<?= Yii::$app->urlManager->createUrl(['/engineering/working-list/transmittal-status-auto']) ?>&mdrId=' + id;
    }
    $.pjax.reload({
        container: '#transmittal-status-pjax',
        url: url,
        timeout: false,
        push: false,
        replace: false,
    });
    $('#transmittal-status-modal').modal('show');
}
</script>