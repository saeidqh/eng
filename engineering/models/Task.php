<?php

namespace app\modules\engineering\models;

use Yii;
use app\modules\engineering\models\Review;
use app\modules\engineering\models\Revision;
use app\modules\engineering\models\RevisionSearch;
use app\modules\engineering\models\Mdr;
use app\modules\engineering\models\ReviewAttachment;

/**
 * This is the model class for table "eng_table_review_task".
 *
 * @property integer $task_id
 * @property integer $review_id
 * @property integer $receiver_user_id
 * @property string $comment
 * @property string $status
 * @property string $reply_text
 * @property string $reply_status
 * @property string $attachment_file
 * @property string $reply_date
 * @property integer $force_reply
 * @property integer $force_by
 * @property string $force_reason
 * @property string $created_at
 *
 * @property EngTableReview $review
 */
class Task extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'eng_table_review_task';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['review_id', 'receiver_user_id'], 'required'],
            [['review_id', 'receiver_user_id', 'force_reply', 'force_by'], 'integer'],
            [['comment', 'reply_text'], 'string'],
            [['reply_date', 'created_at'], 'safe'],
            [['status', 'reply_status'], 'string', 'max' => 50],
            [['attachment_file'], 'string', 'max' => 500],
            [['force_reason'], 'string', 'max' => 255],
            [['review_id'], 'exist', 'skipOnError' => true, 'targetClass' => Review::className(), 'targetAttribute' => ['review_id' => 'review_id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'task_id' => 'Task ID',
            'review_id' => 'Review ID',
            'receiver_user_id' => 'Receiver User ID',
            'comment' => 'Comment',
            'status' => 'Status',
            'reply_text' => 'Reply Text',
            'reply_status' => 'Reply Status',
            'attachment_file' => 'Attachment File',
            'reply_date' => 'Reply Date',
            'force_reply' => 'Force Reply',
            'force_by' => 'Force By',
            'force_reason' => 'Force Reason',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getReview()
    {
        return $this->hasOne(Review::className(), ['review_id' => 'review_id']);
    }
    /**
 * @return \yii\db\ActiveQuery
 */
public function getReceiver()
{
    return $this->hasOne(\app\modules\account\models\User::className(), ['UserID' => 'receiver_user_id']);
}
/**
 * @return \yii\db\ActiveQuery
 */
public function getAttachments()
{
    return $this->hasMany(ReviewAttachment::className(), ['task_id' => 'task_id']);
}
}
