<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $revision app\modules\engineering\models\Revision */
/* @var $contractLevel integer */
/* @var $currentStatus string */
/* @var $transmittals array */
?>

<div class="transmittal-status">

    <!-- ============================================ -->
    <!-- اطلاعات مدرک -->
    <!-- ============================================ -->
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
                            <th>رویژن فعلی</th>
                            <td>Rev<?= $revision->revision_no ?></td>
                        </tr>
                        <tr>
                            <th>سطح قراردادی</th>
                            <td>
                                <?php if ($contractLevel == 3): ?>
                                    <span class="label label-warning">سه سطحی</span>
                                    <small class="text-muted">(کارفرما ↔ پیمانکار ↔ مشاور)</small>
                                <?php else: ?>
                                    <span class="label label-primary">دو سطحی</span>
                                    <small class="text-muted">(کارفرما ↔ پیمانکار)</small>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>وضعیت فعلی</th>
                            <td>
                                <?php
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
                                $status = $statusLabels[$currentStatus] ?? $currentStatus;
                                $color = $statusColors[$currentStatus] ?? 'label label-default';
                                echo '<span class="' . $color . '" style="font-size:14px;">' . $status . '</span>';
                                ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- گردش کار (Workflow) -->
    <!-- ============================================ -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-code-fork"></i> گردش کار
                    <small class="text-muted">
                        <?= $contractLevel == 3 ? '(سه سطحی)' : '(دو سطحی)' ?>
                    </small>
                </div>
                <div class="panel-body">
                    <?php
                    // تعریف مراحل بر اساس سطح قراردادی
                    if ($contractLevel == 3) {
                        $workflowSteps = [
                            ['step' => 1, 'name' => 'تولید مدرک توسط مشاور', 'icon' => 'fa-pencil', 'color' => 'primary'],
                            ['step' => 2, 'name' => 'بررسی داخلی مشاور', 'icon' => 'fa-check', 'color' => 'info'],
                            ['step' => 3, 'name' => 'کنترل اسناد (DCC) مشاور', 'icon' => 'fa-file', 'color' => 'info'],
                            ['step' => 4, 'name' => 'ارسال به پیمانکار', 'icon' => 'fa-send', 'color' => 'warning'],
                            ['step' => 5, 'name' => 'بررسی پیمانکار', 'icon' => 'fa-search', 'color' => 'info'],
                            ['step' => 6, 'name' => 'ارسال به کارفرما', 'icon' => 'fa-send', 'color' => 'warning'],
                            ['step' => 7, 'name' => 'بررسی کارفرما', 'icon' => 'fa-search', 'color' => 'info'],
                            ['step' => 8, 'name' => 'پاسخ کارفرما', 'icon' => 'fa-reply', 'color' => 'warning'],
                            ['step' => 9, 'name' => 'اعمال تغییرات توسط مشاور', 'icon' => 'fa-edit', 'color' => 'info'],
                            ['step' => 10, 'name' => 'ارسال مجدد', 'icon' => 'fa-send', 'color' => 'warning'],
                            ['step' => 11, 'name' => 'تایید نهایی کارفرما', 'icon' => 'fa-check-circle', 'color' => 'success'],
                            ['step' => 12, 'name' => 'AFC (قابل اجرا)', 'icon' => 'fa-flag-checkered', 'color' => 'success'],
                        ];
                    } else {
                        $workflowSteps = [
                            ['step' => 1, 'name' => 'تولید مدرک توسط پیمانکار', 'icon' => 'fa-pencil', 'color' => 'primary'],
                            ['step' => 2, 'name' => 'بررسی داخلی پیمانکار', 'icon' => 'fa-check', 'color' => 'info'],
                            ['step' => 3, 'name' => 'کنترل اسناد (DCC) پیمانکار', 'icon' => 'fa-file', 'color' => 'info'],
                            ['step' => 4, 'name' => 'ارسال به کارفرما', 'icon' => 'fa-send', 'color' => 'warning'],
                            ['step' => 5, 'name' => 'بررسی کارفرما', 'icon' => 'fa-search', 'color' => 'info'],
                            ['step' => 6, 'name' => 'پاسخ کارفرما', 'icon' => 'fa-reply', 'color' => 'warning'],
                            ['step' => 7, 'name' => 'اعمال تغییرات توسط پیمانکار', 'icon' => 'fa-edit', 'color' => 'info'],
                            ['step' => 8, 'name' => 'ارسال مجدد', 'icon' => 'fa-send', 'color' => 'warning'],
                            ['step' => 9, 'name' => 'تایید نهایی کارفرما', 'icon' => 'fa-check-circle', 'color' => 'success'],
                            ['step' => 10, 'name' => 'AFC (قابل اجرا)', 'icon' => 'fa-flag-checkered', 'color' => 'success'],
                        ];
                    }

                    // تعیین مرحله فعلی بر اساس وضعیت
                    $currentStep = 0;
                    $statusMap = [
                        'draft' => 1,
                        'under_review' => 2,
                        'ready_for_dcc' => 3,
                        'transmitted' => 4,
                        'approved' => 11,
                        'rejected' => 1,
                        'afc' => 12,
                    ];
                    if ($contractLevel == 2) {
                        $statusMap = [
                            'draft' => 1,
                            'under_review' => 2,
                            'ready_for_dcc' => 3,
                            'transmitted' => 4,
                            'approved' => 9,
                            'rejected' => 1,
                            'afc' => 10,
                        ];
                    }
                    $currentStep = $statusMap[$currentStatus] ?? 0;
                    ?>

                    <div class="workflow-timeline">
                        <?php foreach ($workflowSteps as $index => $step): ?>
                            <?php
                            $isCompleted = $step['step'] < $currentStep;
                            $isCurrent = $step['step'] == $currentStep;
                            $isPending = $step['step'] > $currentStep;
                            ?>
                            <div class="workflow-step <?= $isCompleted ? 'completed' : '' ?> <?= $isCurrent ? 'current' : '' ?> <?= $isPending ? 'pending' : '' ?>">
                                <div class="step-icon <?= $isCompleted ? 'bg-success' : ($isCurrent ? 'bg-primary' : 'bg-default') ?>">
                                    <i class="fa <?= $step['icon'] ?>"></i>
                                </div>
                                <div class="step-content">
                                    <div class="step-number">مرحله <?= $step['step'] ?></div>
                                    <div class="step-name <?= $isCompleted ? 'text-success' : ($isCurrent ? 'text-primary' : 'text-muted') ?>">
                                        <?= $step['name'] ?>
                                    </div>
                                    <?php if ($isCurrent): ?>
                                        <span class="label label-primary" style="font-size:10px;">وضعیت فعلی</span>
                                    <?php elseif ($isCompleted): ?>
                                        <span class="label label-success" style="font-size:10px;">✓ انجام شده</span>
                                    <?php else: ?>
                                        <span class="label label-default" style="font-size:10px;">در انتظار</span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($index < count($workflowSteps) - 1): ?>
                                    <div class="step-arrow">
                                        <i class="fa fa-arrow-down"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- تاریخچه ترانسمیتال‌ها -->
    <!-- ============================================ -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-history"></i> تاریخچه ترانسمیتال‌ها
                </div>
                <div class="panel-body">
                    <?php if (empty($transmittals)): ?>
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> هیچ ترانسمیتالی برای این مدرک ارسال نشده است.
                        </div>
                    <?php else: ?>
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>شماره ترانسمیتال</th>
                                    <th>از</th>
                                    <th>به</th>
                                    <th>تاریخ</th>
                                    <th>وضعیت</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transmittals as $index => $trans): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= $trans['number'] ?? '-' ?></td>
                                        <td><?= $trans['from'] ?? '-' ?></td>
                                        <td><?= $trans['to'] ?? '-' ?></td>
                                        <td><?= $trans['date'] ?? '-' ?></td>
                                        <td>
                                            <span class="label label-success">ارسال شده</span>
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
                'onclick' => '$("#transmittal-status-modal").modal("hide");',
            ]) ?>
        </div>
    </div>

</div>

<!-- ============================================ -->
<!-- استایل‌های گردش کار -->
<!-- ============================================ -->
<style>
.workflow-timeline {
    padding: 20px 0;
}

.workflow-step {
    display: flex;
    align-items: flex-start;
    margin-bottom: 10px;
    padding: 10px;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.workflow-step.completed {
    background: #f0fff0;
}

.workflow-step.current {
    background: #e8f4fd;
    border: 2px solid #337ab7;
}

.workflow-step.pending {
    background: #f9f9f9;
}

.step-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
    flex-shrink: 0;
    margin-right: 15px;
}

.bg-success {
    background: #5cb85c;
}
.bg-primary {
    background: #337ab7;
}
.bg-default {
    background: #ccc;
}

.step-content {
    flex: 1;
}

.step-number {
    font-size: 11px;
    color: #999;
}

.step-name {
    font-size: 14px;
    font-weight: bold;
}

.step-arrow {
    text-align: center;
    color: #ccc;
    font-size: 20px;
    margin: 5px 0 5px 20px;
}
</style>