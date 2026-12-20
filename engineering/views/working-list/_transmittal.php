<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\modules\wbs\models\Epsnew;
use app\modules\engineering\models\Poi;
use app\modules\engineering\models\Revision;

/* @var $this yii\web\View */
/* @var $revision app\modules\engineering\models\Revision */
?>

<div class="transmittal-form">

    <?php $form = ActiveForm::begin([
        'id' => 'transmittal-form',
        'action' => ['/engineering/working-list/send-transmittal'],
        'method' => 'post',
        'options' => [
            'data-pjax' => '1',
            'enctype' => 'multipart/form-data',
        ],
    ]); ?>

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
                            <th>وضعیت</th>
                            <td><?= $revision->status ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

<!-- ============================================ -->
<!-- تاریخچه رویژن‌ها -->
<!-- ============================================ -->
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <i class="fa fa-history"></i> تاریخچه رویژن‌ها
            </div>
            <div class="panel-body">
                <?php
                // دریافت تمام رویژن‌های این مدرک با اطلاعات کاربر ایجاد کننده
                $allRevisions = Revision::find()
                    ->where(['mdr_id' => $revision->mdr_id])
                    ->with('creator')  // <-- اضافه کردن with
                    ->orderBy(['revision_no' => SORT_DESC])
                    ->all();
                ?>
                
                <?php if (empty($allRevisions)): ?>
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i> هیچ رویژنی برای این مدرک وجود ندارد.
                    </div>
                <?php else: ?>
                    <table class="table table-striped table-bordered" style="font-size:12px;">
                        <thead>
                            <tr>
                                <th>رویژن</th>
                                <th>وضعیت</th>
                                <th>ایجاد کننده</th>
                                <th>تاریخ ایجاد</th>
                                <th>توضیحات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($allRevisions as $rev): ?>
                                <tr <?= ($rev->revision_id == $revision->revision_id) ? 'class="success"' : '' ?>>
                                    <td>
                                        <strong>Rev<?= $rev->revision_no ?></strong>
                                        <?php if ($rev->revision_id == $revision->revision_id): ?>
                                            <span class="label label-primary">فعلی</span>
                                        <?php endif; ?>
                                    </td>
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
                                        $status = $statusLabels[$rev->status] ?? $rev->status;
                                        $color = $statusColors[$rev->status] ?? 'label label-default';
                                        echo '<span class="' . $color . '">' . $status . '</span>';
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        // نمایش نام و نام خانوادگی به جای ID
                                        if ($rev->creator) {
                                            echo Html::encode($rev->creator->FirstName . ' ' . $rev->creator->LastName);
                                        } else {
                                            echo 'کاربر ' . $rev->created_by;
                                        }
                                        ?>
                                    </td>
                                    <td><?= Yii::$app->formatter->asDatetime($rev->created_at) ?></td>
                                    <td><?= Html::encode($rev->description) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

    <!-- ============================================ -->
    <!-- اطلاعات ترانسمیتال -->
    <!-- ============================================ -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-send"></i> اطلاعات ترانسمیتال
                </div>
                <div class="panel-body">
                    <?= Html::hiddenInput('revision_id', $revision->revision_id) ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>شماره ترانسمیتال</label>
                                <?= Html::textInput('transmittal_number', 'TE-' . date('Y') . '-' . rand(1000, 9999), [
                                    'class' => 'form-control',
                                    'readonly' => true,
                                ]) ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>تاریخ</label>
                                <?= Html::textInput('transmittal_date', date('Y-m-d'), [
                                    'class' => 'form-control',
                                    'readonly' => true,
                                ]) ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>از شرکت</label>
                                <?= Html::textInput('from_company', Yii::$app->user->identity->companyName ?? 'شرکت مهندسی', [
                                    'class' => 'form-control',
                                    'readonly' => true,
                                ]) ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>به شرکت</label>
                                <?= Select2::widget([
                                    'name' => 'to_company',
                                    'data' => ArrayHelper::map(
                                        \app\modules\OBS\models\Company::find()
                                            ->where(['isActive' => 1])
                                            ->all(),
                                        'companyIdRef',
                                        'shortTitle'
                                    ),
                                    'options' => [
                                        'placeholder' => 'انتخاب شرکت مقصد ...',
                                    ],
                                    'pluginOptions' => [
                                        'allowClear' => true,
                                    ],
                                ]) ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>هدف ارسال (POI)</label>
                                <?= Select2::widget([
                                    'name' => 'poi_id',
                                    'data' => ArrayHelper::map(
                                        Poi::find()
                                            ->where(['is_active' => 1])
                                            ->all(),
                                        'poi_id',
                                        'poi_name'
                                    ),
                                    'options' => [
                                        'placeholder' => 'انتخاب هدف ارسال ...',
                                    ],
                                    'pluginOptions' => [
                                        'allowClear' => true,
                                    ],
                                ]) ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>موضوع</label>
                                <?= Html::textInput('subject', 'ارسال مدرک ' . $revision->mdr->doc_number, [
                                    'class' => 'form-control',
                                ]) ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>توضیحات</label>
                                <?= Html::textarea('description', '', [
                                    'class' => 'form-control',
                                    'rows' => 3,
                                    'placeholder' => 'توضیحات ترانسمیتال ...',
                                ]) ?>
                            </div>
                        </div>
                    </div>

                    <!-- ============================================ -->
                    <!-- بخش پیوست مدرک -->
                    <!-- ============================================ -->
                    <div class="row" style="margin-top:15px; border-top:1px solid #ddd; padding-top:15px;">
                        <div class="col-md-12">
                            <div class="well well-sm" style="background:#f9f9f9;">
                                <h5><i class="fa fa-paperclip"></i> پیوست مدرک</h5>
                                <p class="text-muted" style="font-size:12px;">فایل مدرک را برای ارسال در ترانسمیتال پیوست کنید.</p>
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label>انتخاب فایل</label>
                                            <?= Html::fileInput('attachment_document', null, [
                                                'class' => 'form-control',
                                                'accept' => '.pdf,.doc,.docx,.xlsx,.dwg,.dxf,.jpg,.png',
                                            ]) ?>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>توضیحات پیوست</label>
                                            <?= Html::textInput('attachment_description', '', [
                                                'class' => 'form-control',
                                                'placeholder' => 'توضیحات فایل ...',
                                            ]) ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div id="attachment-preview" style="display:none; margin-top:10px;">
                                            <div class="alert alert-info">
                                                <i class="fa fa-file"></i> 
                                                <span id="attachment-file-name"></span>
                                                <button type="button" class="btn btn-xs btn-danger pull-left" onclick="removeAttachment()">
                                                    <i class="fa fa-times"></i> حذف
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- دکمه‌ها -->
    <!-- ============================================ -->
    <div class="row">
        <div class="col-md-12 text-right">
            <div class="form-group">
                <?= Html::submitButton('<i class="fa fa-send"></i> ارسال ترانسمیتال', [
                    'class' => 'btn btn-success',
                ]) ?>
                <?= Html::button('انصراف', [
                    'class' => 'btn btn-default',
                    'onclick' => '$("#transmittal-modal").modal("hide");',
                ]) ?>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<!-- ============================================ -->
<!-- جاوااسکریپت برای پیش‌نمایش فایل -->
<!-- ============================================ -->
<script>
$(document).ready(function() {
    // پیش‌نمایش فایل انتخاب شده
    $('input[name="attachment_document"]').on('change', function() {
        var file = this.files[0];
        if (file) {
            $('#attachment-file-name').text(file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)');
            $('#attachment-preview').show();
        } else {
            $('#attachment-preview').hide();
        }
    });
});

function removeAttachment() {
    $('input[name="attachment_document"]').val('');
    $('#attachment-preview').hide();
}
</script>

<!-- ============================================ -->
<!-- استایل‌های اضافی -->
<!-- ============================================ -->
<style>
.table-history tr.success {
    background-color: #dff0d8 !important;
}
.table-history tr.success td {
    background-color: #dff0d8 !important;
}
</style>