<?php

namespace app\modules\engineering\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\modules\engineering\models\Mdr;
use app\modules\engineering\models\MdrSearch;
use app\modules\engineering\models\Revision;
use app\modules\engineering\services\RevisionService;
use app\modules\engineering\services\ReviewService;
use app\modules\OBS\models\Obsnew;
use app\modules\account\models\User;
use app\modules\engineering\models\Poi;
use app\modules\OBS\models\Company;

class WorkingListController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => [
                            'index',
                            'collaborate',
                            'collaborate-auto',
                            'send-collaborate',
                            'reply',
                            'force-reply-modal',
                            'submit-reply',
                            'force-reply',
                            'transmittal',
                            'transmittal-auto',
                            'send-transmittal',
                            'review-status',
                           'transmittal',        
                            'transmittal-auto',    
                            'send-transmittal',
                            'task-detail',
                            'download-attachment',
                            'transmittal-status-auto',
                            'transmittal-status',
                            
                        ],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * صفحه اصلی Working List
     */
// =====================================================
// قدم ۵: اصلاح actionIndex برای فیلتر بر اساس دسترسی
// =====================================================

public function actionIndex()
{
    $userId = Yii::$app->user->id;
    $isCandoAdmin = \app\access\AccessControl::isAccess(['obs', 'check' => 'isCandoAdmin', 'errorException' => false]);

    // ========== دریافت MDRها ==========
    $query = Mdr::find()
        ->where(['is_deleted' => 0]);

    if (!$isCandoAdmin) {
        $userObs = Obsnew::find()
            ->where(['obsId' => Yii::$app->session->get('ObsPosition')])
            ->one();
        
        $projectId = $userObs->ProjectIDRef ?? null;
        $discipline = $userObs->obsTitle ?? null;

        if ($projectId) {
            $query->andWhere(['project_id' => $projectId]);
        }
        if ($discipline) {
            $query->andWhere(['discipline' => $discipline]);
        }
    }

    $mdrs = $query->orderBy(['doc_number' => SORT_ASC])->all();

    // دریافت وظایف کاربر
    $tasks = ReviewService::getUserTasks($userId);

    return $this->render('index', [
        'mdrs' => $mdrs,
        'tasks' => $tasks,
    ]);
}

public function actionCollaborateAuto($mdrId)
{

    
    // بررسی وجود MDR

    $mdr = Mdr::findOne($mdrId);
    if (!$mdr) {
        
        throw new \yii\web\NotFoundHttpException('MDR یافت نشد.');
    }


    // بررسی وجود رویژن

    $revision = Revision::find()
        ->where(['mdr_id' => $mdrId])
        ->orderBy(['revision_no' => SORT_DESC])
        ->one();


    // اگر رویژن وجود نداشت، اولین رویژن را بساز
    if (!$revision) {
        
        $revision = new Revision();
        $revision->mdr_id = $mdrId;
        $revision->revision_no = '0';
        $revision->status = 'draft';
        $revision->owner_user_id = Yii::$app->user->id;
        $revision->created_by = Yii::$app->user->id;
        
    
        
        if (!$revision->save()) {

            throw new \yii\web\ServerErrorHttpException('خطا در ایجاد رویژن: ' . json_encode($revision->getErrors()));
        }
 
    }

    // دریافت کاربران پروژه برای انتخاب

    $projectId = $mdr->project_id;

    
    $users = $this->getProjectUsers($projectId);

    return $this->renderAjax('_collaborate', [
        'revision' => $revision,
        'users' => $users,
    ]);
}

public function actionCollaborate($revisionId)
{
    $revision = Revision::findOne($revisionId);
    if (!$revision) {
        throw new \yii\web\NotFoundHttpException('رویژن یافت نشد.');
    }

    // دریافت کاربران پروژه برای انتخاب
    $projectId = $revision->mdr->project_id;
    $users = $this->getProjectUsers($projectId);

    return $this->renderAjax('_collaborate', [
        'revision' => $revision,
        'users' => $users,
    ]);
}

    public function actionSendCollaborate()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $revisionId = Yii::$app->request->post('revision_id');
        $reviewerIds = Yii::$app->request->post('reviewers', []);
        $comments = Yii::$app->request->post('comments', []);

        if (empty($reviewerIds)) {
            return ['success' => false, 'message' => 'حداقل یک نفر را انتخاب کنید.'];
        }

        $result = ReviewService::startCollaborate($revisionId, $reviewerIds, $comments);

        return $result;
    }

    public function actionReply($taskId)
    {
        $task = \app\modules\engineering\models\Task::findOne($taskId);
        if (!$task) {
            throw new \yii\web\NotFoundHttpException('وظیفه یافت نشد.');
        }

        return $this->renderAjax('_reply', [
            'task' => $task,
        ]);
    }

    public function actionSubmitReply()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $taskId = Yii::$app->request->post('task_id');
        $replyText = Yii::$app->request->post('reply_text');
        $replyStatus = Yii::$app->request->post('reply_status');

        $task = \app\modules\engineering\models\Task::findOne($taskId);
        if (!$task) {
            return ['success' => false, 'message' => 'وظیفه یافت نشد.'];
        }

        $task->reply_text = $replyText;
        $task->reply_status = $replyStatus;
        $task->status = 'replied';
        $task->reply_date = date('Y-m-d H:i:s');

        if ($task->save()) {
            // بررسی تکمیل Review
            \app\modules\engineering\services\ReviewService::completeReview($task->review_id);
            return ['success' => true, 'message' => 'پاسخ با موفقیت ثبت شد.'];
        }

        return ['success' => false, 'message' => 'خطا در ثبت پاسخ.'];
    }
private function getProjectUsers($projectId)
{
    // دریافت OBSهای پروژه
    $obsList = Obsnew::find()
        ->where(['ProjectIDRef' => $projectId])
        ->andWhere(['isActive' => 1])
        ->all();

    $obsIds = [];
    foreach ($obsList as $obs) {
        $obsIds[] = $obs->obsId;
    }

    if (empty($obsIds)) {
        return [];
    }

    // دریافت کاربران از جدول user_table_user_obs
    $users = (new \yii\db\Query())
        ->select(['u.UserID', "CONCAT(u.FirstName, ' ', u.LastName) as fullName"])
        ->from('user_table_user u')
        ->innerJoin('user_table_user_obs uo', 'uo.UserIDRef = u.UserID')
        ->where(['IN', 'uo.OBSCategory3IDRef', $obsIds])
        ->andWhere(['u.isActive' => 1])
        ->andWhere(['OR', ['uo.isDeleted' => 0], ['uo.isDeleted' => null]])
        ->all();

    return $users;
}

public function actionReviewStatus($revisionId)
{
    $revision = Revision::findOne($revisionId);
    if (!$revision) {
        throw new \yii\web\NotFoundHttpException('رویژن یافت نشد.');
    }

    // دریافت تمام Review‌های این رویژن
    $reviews = $revision->getReviews()->all();
    
    // دریافت تمام Task‌های این Review‌ها
    $tasks = [];
    foreach ($reviews as $review) {
        // ========== درست: Task ==========
        $reviewTasks = \app\modules\engineering\models\Task::find()
            ->where(['review_id' => $review->review_id])
            ->with('receiver')
            ->all();
        $tasks = array_merge($tasks, $reviewTasks);
    }

    return $this->renderAjax('_review_status', [
        'revision' => $revision,
        'tasks' => $tasks,
    ]);
}

public function actionForceReplyModal($taskId)
{
    $task = \app\modules\engineering\models\Task::findOne($taskId);
    if (!$task) {
        throw new \yii\web\NotFoundHttpException('وظیفه یافت نشد.');
    }

    return $this->renderAjax('_force_reply', [
        'task' => $task,
    ]);
}


public function actionForceReply()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

    $taskId = Yii::$app->request->post('task_id');
    $reason = Yii::$app->request->post('reason');

    $task = \app\modules\engineering\models\Task::findOne($taskId);
    if (!$task) {
        return ['success' => false, 'message' => 'وظیفه یافت نشد.'];
    }

    // فقط Owner می‌تواند Force Reply کند
    $revision = Revision::findOne($task->review->revision_id);
    if ($revision->owner_user_id != Yii::$app->user->id) {
        return ['success' => false, 'message' => 'شما مجاز به Force Reply نیستید.'];
    }

    if ($task->status != 'pending') {
        return ['success' => false, 'message' => 'این شخص قبلاً پاسخ داده است.'];
    }

    $task->status = 'force_completed';
    $task->force_reply = 1;
    $task->force_by = Yii::$app->user->id;
    $task->force_reason = $reason;
    $task->reply_date = date('Y-m-d H:i:s');
    $task->reply_text = 'اجبار به پاسخ: ' . $reason;
    
    if ($task->save()) {
        // بررسی تکمیل Review
        \app\modules\engineering\services\ReviewService::completeReview($task->review_id);
        return ['success' => true, 'message' => 'Force Reply با موفقیت انجام شد.'];
    }

    return ['success' => false, 'message' => 'خطا در Force Reply.'];
}

/**
 * مودال Transmittal
 */
public function actionTransmittal($revisionId)
{
    $revision = Revision::findOne($revisionId);
    if (!$revision) {
        throw new \yii\web\NotFoundHttpException('رویژن یافت نشد.');
    }

    return $this->renderAjax('_transmittal', [
        'revision' => $revision,
    ]);
}
/**
 * ایجاد خودکار رویژن و باز کردن مودال Transmittal
 */
public function actionTransmittalAuto($mdrId)
{
    $mdr = Mdr::findOne($mdrId);
    if (!$mdr) {
        throw new \yii\web\NotFoundHttpException('MDR یافت نشد.');
    }

    $revision = Revision::find()
        ->where(['mdr_id' => $mdrId])
        ->orderBy(['revision_no' => SORT_DESC])
        ->one();

    if (!$revision) {
        $revision = new Revision();
        $revision->mdr_id = $mdrId;
        $revision->revision_no = '0';
        $revision->status = 'draft';
        $revision->owner_user_id = Yii::$app->user->id;
        $revision->created_by = Yii::$app->user->id;
        $revision->save();
    }

    return $this->renderAjax('_transmittal', [
        'revision' => $revision,
    ]);
}
public function actionSendTransmittal()
{
    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

    $revisionId = Yii::$app->request->post('revision_id');
    $toCompany = Yii::$app->request->post('to_company');
    $poiId = Yii::$app->request->post('poi_id');
    $subject = Yii::$app->request->post('subject');
    $description = Yii::$app->request->post('description');

    if (empty($toCompany)) {
        return ['success' => false, 'message' => 'لطفاً شرکت مقصد را انتخاب کنید.'];
    }

    if (empty($poiId)) {
        return ['success' => false, 'message' => 'لطفاً هدف ارسال را انتخاب کنید.'];
    }

    // TODO: ذخیره ترانسمیتال در دیتابیس

    return [
        'success' => true,
        'message' => 'Transmittal با موفقیت ارسال شد.',
        'transmittal_number' => 'TE-' . date('Y') . '-' . rand(1000, 9999),
    ];
}

/**
 * نمایش جزئیات یک Task (پیام و فایل‌های کاربر)
 */
public function actionTaskDetail($taskId)
{
    $task = \app\modules\engineering\models\Task::findOne($taskId);
    if (!$task) {
        throw new \yii\web\NotFoundHttpException('وظیفه یافت نشد.');
    }

    // دریافت فایل‌های پیوست این Task
    $attachments = $task->getAttachments()->all();

    return $this->renderAjax('_task_detail', [
        'task' => $task,
        'attachments' => $attachments,
    ]);
}
/**
 * دانلود فایل پیوست
 */
public function actionDownloadAttachment($id)
{
    $attachment = \app\modules\engineering\models\ReviewAttachment::findOne($id);
    if (!$attachment) {
        throw new \yii\web\NotFoundHttpException('فایل یافت نشد.');
    }

    $filePath = Yii::getAlias('@app') . $attachment->file_path;
    if (!file_exists($filePath)) {
        throw new \yii\web\NotFoundHttpException('فایل در سرور وجود ندارد.');
    }

    return Yii::$app->response->sendFile($filePath, $attachment->file_name);
}
/**
 * نمایش وضعیت ترانسمیتال و گردش کار
 */
public function actionTransmittalStatus($revisionId)
{
    $revision = Revision::findOne($revisionId);
    if (!$revision) {
        throw new \yii\web\NotFoundHttpException('رویژن یافت نشد.');
    }

    // دریافت سطح قراردادی پروژه
    $project = $revision->mdr->project;
    $contractLevel = $project->contract_level ?? 2; // پیش‌فرض: دو سطحی

    // دریافت وضعیت فعلی
    $currentStatus = $revision->status;
    
    // دریافت تاریخچه ترانسمیتال‌ها (در صورت وجود)
    $transmittals = []; // TODO: دریافت از جدول ترانسمیتال

    return $this->renderAjax('_transmittal_status', [
        'revision' => $revision,
        'contractLevel' => $contractLevel,
        'currentStatus' => $currentStatus,
        'transmittals' => $transmittals,
    ]);
}

/**
 * وضعیت ترانسمیتال برای مدارک بدون رویژن
 */
public function actionTransmittalStatusAuto($mdrId)
{
    $mdr = Mdr::findOne($mdrId);
    if (!$mdr) {
        throw new \yii\web\NotFoundHttpException('MDR یافت نشد.');
    }

    $revision = Revision::find()
        ->where(['mdr_id' => $mdrId])
        ->orderBy(['revision_no' => SORT_DESC])
        ->one();

    if (!$revision) {
        $revision = new Revision();
        $revision->mdr_id = $mdrId;
        $revision->revision_no = '0';
        $revision->status = 'draft';
        $revision->owner_user_id = Yii::$app->user->id;
        $revision->created_by = Yii::$app->user->id;
        $revision->save();
    }

    return $this->redirect(['transmittal-status', 'revisionId' => $revision->revision_id]);
}
}