<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\web\JsExpression;

/* @var $this yii\web\View */
/* @var $revision app\modules\engineering\models\Revision */
/* @var $users array */
?>

<div class="collaborate-form">

    <?php $form = ActiveForm::begin([
        'id' => 'collaborate-form',
        'action' => ['/engineering/working-list/send-collaborate'],
        'method' => 'post',
        'options' => [
            'data-pjax' => '1',
            'enctype' => 'multipart/form-data',
        ],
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

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <i class="fa fa-users"></i> انتخاب افراد
                </div>
                <div class="panel-body">
                    <?= Html::hiddenInput('revision_id', $revision->revision_id) ?>
                    
                    <?= Select2::widget([
                        'name' => 'reviewers[]',
                        'value' => [],
                        'data' => ArrayHelper::map($users, 'UserID', 'fullName'),
                        'options' => [
                            'placeholder' => 'افراد را انتخاب کنید ...',
                            'multiple' => true,
                            'id' => 'reviewers-select',
                        ],
                        'pluginOptions' => [
                            'allowClear' => true,
                            'tokenSeparators' => [',', ' '],
                        ],
                    ]) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- بخش پیام و فایل برای هر کاربر -->
    <!-- ============================================ -->
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default" id="user-comments-panel" style="display:none;">
                <div class="panel-heading">
                    <i class="fa fa-comment"></i> پیام و فایل برای هر فرد
                </div>
                <div class="panel-body" id="user-comments-container">
                    <!-- باکس‌ها به صورت داینامیک اضافه می‌شوند -->
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 text-right">
            <?= Html::submitButton('<i class="fa fa-send"></i> ارسال', [
                'class' => 'btn btn-success',
            ]) ?>
            <?= Html::button('انصراف', [
                'class' => 'btn btn-default',
                'onclick' => '$("#collaborate-modal").modal("hide");',
            ]) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<!-- ============================================ -->
<!-- جاوااسکریپت برای مدیریت پیام‌ها -->
<!-- ============================================ -->
<script>
$(document).ready(function() {
    var usersData = <?= json_encode(ArrayHelper::map($users, 'UserID', 'fullName')) ?>;
    var container = $('#user-comments-container');
    var panel = $('#user-comments-panel');
    var selectedUsers = {};

    // تابع برای ایجاد باکس پیام برای یک کاربر
    function createUserCommentBox(userId, userName) {
        var boxId = 'user-box-' + userId;
        var commentId = 'comment-' + userId;
        var fileId = 'file-' + userId;
        
        return `
            <div class="user-comment-box" id="${boxId}" style="border:1px solid #ddd; border-radius:5px; padding:15px; margin-bottom:10px; background:#f9f9f9;">
                <div class="row">
                    <div class="col-md-12">
                        <strong><i class="fa fa-user"></i> ${userName}</strong>
                    </div>
                </div>
                <div class="row" style="margin-top:10px;">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="${commentId}">پیام</label>
                            <textarea class="form-control" id="${commentId}" name="comments[${userId}]" rows="2" placeholder="پیام خود را برای ${userName} وارد کنید..."></textarea>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="${fileId}">فایل پیوست</label>
                            <input type="file" class="form-control" id="${fileId}" name="attachments[${userId}]" accept=".pdf,.doc,.docx,.xlsx,.jpg,.png,.zip">
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    // تابع برای به‌روزرسانی باکس‌ها
    function updateUserBoxes() {
        var selected = $('#reviewers-select').val();
        if (!selected || selected.length === 0) {
            panel.hide();
            container.empty();
            selectedUsers = {};
            return;
        }

        panel.show();
        var currentBoxes = {};
        container.children('.user-comment-box').each(function() {
            var id = $(this).attr('id').replace('user-box-', '');
            currentBoxes[id] = true;
        });

        // اضافه کردن باکس‌های جدید
        var html = '';
        var hasNew = false;
        $.each(selected, function(index, userId) {
            if (!currentBoxes[userId]) {
                hasNew = true;
            }
            var userName = usersData[userId] || 'کاربر ' + userId;
            html += createUserCommentBox(userId, userName);
        });

        if (hasNew) {
            container.html(html);
        } else if (Object.keys(currentBoxes).length !== selected.length) {
            // اگر تعداد باکس‌ها با تعداد انتخاب‌ها برابر نیست، همه را بازسازی کن
            var allHtml = '';
            $.each(selected, function(index, userId) {
                var userName = usersData[userId] || 'کاربر ' + userId;
                allHtml += createUserCommentBox(userId, userName);
            });
            container.html(allHtml);
        }

        selectedUsers = {};
        $.each(selected, function(index, userId) {
            selectedUsers[userId] = true;
        });
    }

    // رویداد تغییر در Select2
    $('#reviewers-select').on('change', function() {
        updateUserBoxes();
    });

    // اگر کاربری از قبل انتخاب شده بود (برای ویرایش)
    if ($('#reviewers-select').val() && $('#reviewers-select').val().length > 0) {
        updateUserBoxes();
    }
});
</script>

<!-- ============================================ -->
<!-- استایل‌های اضافی -->
<!-- ============================================ -->
<style>
.user-comment-box {
    transition: all 0.3s ease;
}
.user-comment-box:hover {
    border-color: #5cb85c !important;
    background: #f0fff0 !important;
}
#user-comments-panel {
    animation: fadeIn 0.3s ease;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>