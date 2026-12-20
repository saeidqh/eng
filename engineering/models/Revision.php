<?php

namespace app\modules\engineering\models;

use Yii;
use app\modules\engineering\models\Review;
use app\modules\engineering\models\Revision;
use app\modules\engineering\models\RevisionSearch;
use app\modules\engineering\models\Task;
use app\modules\engineering\models\Mdr;


/**
 * This is the model class for table "eng_table_revision".
 *
 * @property integer $revision_id
 * @property integer $mdr_id
 * @property string $revision_no
 * @property string $status
 * @property integer $owner_user_id
 * @property string $file_path
 * @property string $file_name
 * @property integer $file_size
 * @property string $description
 * @property integer $created_by
 * @property string $created_at
 * @property integer $updated_by
 * @property string $updated_at
 *
 * @property EngTableReview[] $engTableReviews
 * @property EngTableMdr $mdr
 */
class Revision extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'eng_table_revision';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['mdr_id', 'revision_no'], 'required'],
            [['mdr_id', 'owner_user_id', 'file_size', 'created_by', 'updated_by'], 'integer'],
            [['description'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['revision_no'], 'string', 'max' => 20],
            [['status'], 'string', 'max' => 50],
            [['file_path'], 'string', 'max' => 500],
            [['file_name'], 'string', 'max' => 255],
            [['mdr_id'], 'exist', 'skipOnError' => true, 'targetClass' => Mdr::className(), 'targetAttribute' => ['mdr_id' => 'mdr_id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'revision_id' => 'Revision ID',
            'mdr_id' => 'Mdr ID',
            'revision_no' => 'Revision No',
            'status' => 'Status',
            'owner_user_id' => 'Owner User ID',
            'file_path' => 'File Path',
            'file_name' => 'File Name',
            'file_size' => 'File Size',
            'description' => 'Description',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_by' => 'Updated By',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEngTableReviews()
    {
        return $this->hasMany(Review::className(), ['revision_id' => 'revision_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMdr()
    {
        return $this->hasOne(Mdr::className(), ['mdr_id' => 'mdr_id']);
    }
    // در models/Revision.php

/**
 * @return \yii\db\ActiveQuery
 */
public function getReviews()
{
    return $this->hasMany(Review::className(), ['revision_id' => 'revision_id']);
}
/**
 * @return \yii\db\ActiveQuery
 */
public function getCreator()
{
    return $this->hasOne(\app\modules\account\models\User::className(), ['UserID' => 'created_by']);
}
// =====================================================
// قدم ۴: اضافه کردن روابط به مدل Revision
// =====================================================

public function getCurrentFlow()
{
    return $this->hasOne(Workflow::className(), ['flow_id' => 'current_flow_id']);
}

/**
 * بررسی اینکه آیا کاربر می‌تواند این مدرک را ببیند
 */
public function canUserView($userId, $obsId)
{
    // کندو ادمین همیشه می‌تواند ببیند
    if (\app\access\AccessControl::isAccess(['obs', 'check' => 'isCandoAdmin', 'errorException' => false])) {
        return true;
    }

    // اگر کاربر Owner باشد
    if ($this->owner_user_id == $userId) {
        return true;
    }

    // بررسی دسترسی OBS به مرحله فعلی
    if (!$this->current_flow_id) {
        return false;
    }

    return ObsWorkflow::find()
        ->where(['flow_id' => $this->current_flow_id])
        ->andWhere(['obs_id_ref' => $obsId])
        ->andWhere(['can_view' => 1])
        ->exists();
}

/**
 * بررسی اینکه آیا کاربر می‌تواند روی این مدرک اقدام کند
 */
public function canUserAction($userId, $obsId)
{
    // کندو ادمین همیشه می‌تواند اقدام کند
    if (\app\access\AccessControl::isAccess(['obs', 'check' => 'isCandoAdmin', 'errorException' => false])) {
        return true;
    }

    // اگر کاربر Owner باشد
    if ($this->owner_user_id == $userId) {
        return true;
    }

    if (!$this->current_flow_id) {
        return false;
    }

    return ObsWorkflow::find()
        ->where(['flow_id' => $this->current_flow_id])
        ->andWhere(['obs_id_ref' => $obsId])
        ->andWhere(['can_action' => 1])
        ->exists();
}

/**
 * انتقال به مرحله بعدی
 */
public function moveToNextFlow()
{
    if (!$this->current_flow_id) {
        return false;
    }

    $currentFlow = Workflow::findOne($this->current_flow_id);
    if (!$currentFlow) {
        return false;
    }

    // دریافت نوع گردش کار از پروژه
    $contractLevel = $this->mdr->project->contract_level ?? 2;
    $type = $contractLevel == 3 ? 'three_level' : 'two_level';

    $nextFlow = $currentFlow->getNextFlow($type);
    if (!$nextFlow) {
        return false;
    }

    $this->current_flow_id = $nextFlow->flow_id;
    return $this->save();
}
}
