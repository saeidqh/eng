<?php

namespace app\modules\engineering\models;

use Yii;
use app\modules\engineering\models\Review;
use app\modules\engineering\models\Revision;
use app\modules\engineering\models\RevisionSearch;
use app\modules\engineering\models\Task;

/**
 * This is the model class for table "eng_table_review".
 *
 * @property integer $review_id
 * @property integer $revision_id
 * @property string $status
 * @property integer $created_by
 * @property string $created_at
 * @property string $completed_at
 * @property string $cancelled_at
 *
 * @property EngTableRevision $revision
 * @property EngTableReviewTask[] $engTableReviewTasks
 */
class Review extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'eng_table_review';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['revision_id'], 'required'],
            [['revision_id', 'created_by'], 'integer'],
            [['created_at', 'completed_at', 'cancelled_at'], 'safe'],
            [['status'], 'string', 'max' => 50],
            [['revision_id'], 'exist', 'skipOnError' => true, 'targetClass' => Revision::className(), 'targetAttribute' => ['revision_id' => 'revision_id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'review_id' => 'Review ID',
            'revision_id' => 'Revision ID',
            'status' => 'Status',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'completed_at' => 'Completed At',
            'cancelled_at' => 'Cancelled At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRevision()
    {
        return $this->hasOne(Revision::className(), ['revision_id' => 'revision_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEngTableReviewTasks()
    {
        return $this->hasMany(Task::className(), ['review_id' => 'review_id']);
    }
    /**
 * @return \yii\db\ActiveQuery
 */
public function getCreator()
{
    return $this->hasOne(\app\modules\account\models\User::className(), ['UserID' => 'created_by']);
}
}
