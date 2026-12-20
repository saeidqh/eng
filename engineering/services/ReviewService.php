<?php

namespace app\modules\engineering\services;

use Yii;
use app\modules\engineering\models\Review;
use app\modules\engineering\models\Task;
use app\modules\engineering\models\Revision;
use app\modules\account\models\User;

class ReviewService
{
    /**
     * شروع Collaborate جدید
     */
    public static function startCollaborate($revisionId, $reviewerIds, $comments = [], $attachments = [])
    {
        $revision = Revision::findOne($revisionId);
        if (!$revision) {
            return ['success' => false, 'message' => 'رویژن یافت نشد.'];
        }

        // بررسی اینکه کاربر مجاز است
        if ($revision->owner_user_id != Yii::$app->user->id) {
            return ['success' => false, 'message' => 'شما مجاز به ارسال Collaborate نیستید.'];
        }

        // ایجاد Review جدید
        $review = new Review();
        $review->revision_id = $revisionId;
        $review->status = 'open';
        $review->created_by = Yii::$app->user->id;
        
        if (!$review->save()) {
            return ['success' => false, 'message' => 'خطا در ایجاد Collaborate.'];
        }

        // ایجاد Task برای هر شخص
        $taskCount = 0;
        foreach ($reviewerIds as $userId) {
            $task = new Task();
            $task->review_id = $review->review_id;
            $task->receiver_user_id = $userId;
            $task->comment = $comments[$userId] ?? null;
            $task->status = 'pending';
            
            if ($task->save()) {
                $taskCount++;
                
                // ارسال Notification
                self::sendNotification($userId, $revision, $review);
            }
        }

        // به‌روزرسانی وضعیت رویژن
        $revision->status = 'under_review';
        $revision->save();

        return [
            'success' => true,
            'review' => $review,
            'task_count' => $taskCount,
            'message' => 'Collaborate با موفقیت ارسال شد.'
        ];
    }

    /**
     * دریافت وظایف کاربر
     */
public static function getUserTasks($userId)
{
    $isCandoAdmin = \app\access\AccessControl::isAccess(['obs', 'check' => 'isCandoAdmin', 'errorException' => false]);

    $query = Task::find()
        ->joinWith('review')
        ->joinWith('review.revision')
        ->joinWith('review.revision.mdr')
        ->where(['eng_table_review_task.status' => 'pending']);

    // اگر ادمین نیست، فقط وظایف خودش را ببیند
    if (!$isCandoAdmin) {
        $query->andWhere(['eng_table_review_task.receiver_user_id' => $userId]);
    }

    return $query->orderBy(['eng_table_review_task.created_at' => SORT_ASC])->all();
}

    /**
     * دریافت تاریخچه Collaborate یک رویژن
     */
    public static function getReviewHistory($revisionId)
    {
        return Review::find()
            ->where(['revision_id' => $revisionId])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();
    }

    /**
     * بررسی اینکه آیا Collaborate کامل شده است
     */
    public static function isReviewComplete($reviewId)
    {
        $tasks = Task::find()
            ->where(['review_id' => $reviewId])
            ->all();

        foreach ($tasks as $task) {
            if ($task->status == 'pending') {
                return false;
            }
        }

        return true;
    }

    /**
     * تکمیل Collaborate
     */
    public static function completeReview($reviewId)
    {
        $review = Review::findOne($reviewId);
        if (!$review) {
            return false;
        }

        if (!self::isReviewComplete($reviewId)) {
            return false;
        }

        $review->status = 'completed';
        $review->completed_at = date('Y-m-d H:i:s');
        $review->save();

        // به‌روزرسانی وضعیت رویژن
        $revision = Revision::findOne($review->revision_id);
        $revision->status = 'ready_for_dcc';
        $revision->save();

        // ارسال Notification به Owner
        self::sendCompletionNotification($review);

        return true;
    }

    /**
     * ارسال Notification
     */
    private static function sendNotification($userId, $revision, $review)
    {
        // پیاده‌سازی Notification
        // می‌توان از ماژول Notification استفاده کرد
        // یا به سادگی در جدول Notification ذخیره کرد
        return true;
    }

    private static function sendCompletionNotification($review)
    {
        // پیاده‌سازی Notification برای تکمیل Collaborate
        return true;
    }

    /**
     * Force Reply (اجبار به پاسخ)
     */
    public static function forceReply($taskId, $userId, $reason)
    {
        $task = Task::findOne($taskId);
        if (!$task) {
            return ['success' => false, 'message' => 'وظیفه یافت نشد.'];
        }

        // فقط Owner می‌تواند Force Reply کند
        $revision = Revision::findOne($task->review->revision_id);
        if ($revision->owner_user_id != $userId) {
            return ['success' => false, 'message' => 'شما مجاز به Force Reply نیستید.'];
        }

        if ($task->status != 'pending') {
            return ['success' => false, 'message' => 'این شخص قبلاً پاسخ داده است.'];
        }

        $task->status = 'force_completed';
        $task->force_reply = 1;
        $task->force_by = $userId;
        $task->force_reason = $reason;
        $task->reply_date = date('Y-m-d H:i:s');
        $task->reply_text = 'اجبار به پاسخ: ' . $reason;
        
        if ($task->save()) {
            // بررسی تکمیل Review
            if (self::isReviewComplete($task->review_id)) {
                self::completeReview($task->review_id);
            }
            
            return ['success' => true, 'message' => 'Force Reply با موفقیت انجام شد.'];
        }

        return ['success' => false, 'message' => 'خطا در Force Reply.'];
    }
}