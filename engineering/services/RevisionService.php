<?php

namespace app\modules\engineering\services;

use Yii;
use app\modules\engineering\models\Mdr;
use app\modules\engineering\models\Revision;
use app\modules\wbs\models\Epsnew;
use app\modules\OBS\models\Obsnew;

class RevisionService
{
    /**
     * دریافت آخرین رویژن یک مدرک
     */
    public static function getCurrentRevision($mdrId)
    {
        $mdr = Mdr::findOne($mdrId);
        if (!$mdr) {
            return null;
        }
        return $mdr->current_revision;
    }

    /**
     * دریافت تمام رویژن‌های یک مدرک
     */
    public static function getRevisionsByMdr($mdrId)
    {
        return Revision::find()
            ->where(['mdr_id' => $mdrId])
            ->orderBy(['revision_no' => SORT_DESC])
            ->all();
    }

    /**
     * ایجاد رویژن جدید
     */
    public static function createNewRevision($mdrId, $userId, $file = null, $description = null)
    {
        $mdr = Mdr::findOne($mdrId);
        if (!$mdr) {
            return ['success' => false, 'message' => 'مدرک یافت نشد.'];
        }

        // محاسبه شماره رویژن جدید
        $lastRevision = Revision::find()
            ->where(['mdr_id' => $mdrId])
            ->orderBy(['revision_no' => SORT_DESC])
            ->one();

        if ($lastRevision) {
            $newRevisionNo = $lastRevision->revision_no + 1;
        } else {
            $newRevisionNo = 0;
        }

        $revision = new Revision();
        $revision->mdr_id = $mdrId;
        $revision->revision_no = $newRevisionNo;
        $revision->status = 'draft';
        $revision->owner_user_id = $userId;
        $revision->description = $description;
        $revision->created_by = $userId;

        if ($file) {
            // آپلود فایل
            $revision->file_path = $file['path'];
            $revision->file_name = $file['name'];
            $revision->file_size = $file['size'];
        }

        if ($revision->save()) {
            // به‌روزرسانی MDR
            $mdr->current_revision = $newRevisionNo;
            $mdr->current_status = 'in_progress';
            $mdr->save();

            return ['success' => true, 'revision' => $revision];
        }

        return ['success' => false, 'message' => 'خطا در ایجاد رویژن.'];
    }

    /**
     * دریافت رویژن‌های قابل نمایش برای کاربر
     */
    public static function getRevisionsForUser($userId, $projectId = null, $discipline = null)
    {
        $query = Revision::find()
            ->joinWith('mdr')
            ->where(['eng_table_revision.owner_user_id' => $userId])
            ->andWhere(['eng_table_mdr.is_deleted' => 0]);

        if ($projectId) {
            $query->andWhere(['eng_table_mdr.project_id' => $projectId]);
        }

        if ($discipline) {
            $query->andWhere(['eng_table_mdr.discipline' => $discipline]);
        }

        return $query->orderBy(['eng_table_revision.created_at' => SORT_DESC])->all();
    }

    /**
     * بررسی اینکه آیا کاربر می‌تواند این رویژن را مدیریت کند
     */
    public static function canManageRevision($revisionId, $userId)
    {
        $revision = Revision::findOne($revisionId);
        if (!$revision) {
            return false;
        }

        // فقط Owner می‌تواند مدیریت کند
        return $revision->owner_user_id == $userId;
    }
}