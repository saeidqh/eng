<?php

namespace app\modules\engineering\models;

use Yii;

/**
 * This is the model class for table "eng_table_review_attachment".
 *
 * @property integer $attachment_id
 * @property integer $task_id
 * @property integer $review_id
 * @property integer $user_id
 * @property string $file_name
 * @property string $file_path
 * @property integer $file_size
 * @property string $file_type
 * @property string $description
 * @property string $created_at
 *
 * @property Task $task
 */
class ReviewAttachment extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'eng_table_review_attachment';
    }

    public function rules()
    {
        return [
            [['task_id', 'review_id', 'user_id', 'file_name', 'file_path'], 'required'],
            [['task_id', 'review_id', 'user_id', 'file_size'], 'integer'],
            [['description', 'created_at'], 'safe'],
            [['file_name'], 'string', 'max' => 255],
            [['file_path'], 'string', 'max' => 500],
            [['file_type'], 'string', 'max' => 100],
            [['task_id'], 'exist', 'skipOnError' => true, 'targetClass' => Task::className(), 'targetAttribute' => ['task_id' => 'task_id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'attachment_id' => 'شناسه پیوست',
            'task_id' => 'وظیفه',
            'review_id' => 'Collaborate',
            'user_id' => 'کاربر',
            'file_name' => 'نام فایل',
            'file_path' => 'مسیر فایل',
            'file_size' => 'حجم فایل',
            'file_type' => 'نوع فایل',
            'description' => 'توضیحات',
            'created_at' => 'تاریخ آپلود',
        ];
    }

    public function getTask()
    {
        return $this->hasOne(Task::className(), ['task_id' => 'task_id']);
    }

    public function getUser()
    {
        return $this->hasOne(\app\modules\account\models\User::className(), ['UserID' => 'user_id']);
    }

    /**
     * دریافت آدرس کامل فایل برای دانلود
     */
    public function getDownloadUrl()
    {
        return Yii::$app->urlManager->createUrl([
            '/engineering/working-list/download-attachment',
            'id' => $this->attachment_id
        ]);
    }

    /**
     * دریافت حجم فایل به صورت خوانا
     */
    public function getFileSizeLabel()
    {
        if ($this->file_size < 1024) {
            return $this->file_size . ' B';
        } elseif ($this->file_size < 1024 * 1024) {
            return round($this->file_size / 1024, 1) . ' KB';
        } else {
            return round($this->file_size / (1024 * 1024), 1) . ' MB';
        }
    }
}