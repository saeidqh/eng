<?php

namespace app\modules\engineering\models;

use Yii;
use app\modules\wbs\models\Epsnew;

/**
 * This is the model class for table "eng_table_status_eng".
 *
 * @property integer $status_id
 * @property integer $project_id
 * @property string $status_name
 * @property string $description
 * @property integer $is_active
 *
 * @property Epsnew $project
 */
class Status extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'eng_table_status_eng';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['project_id', 'status_name'], 'required'],
            [['project_id', 'is_active'], 'integer'],
            [['description'], 'string'],
            [['status_name'], 'string', 'max' => 255],
            [['project_id'], 'exist', 'skipOnError' => true, 'targetClass' => Epsnew::className(), 'targetAttribute' => ['project_id' => 'EPSID']],
        ];
    }

    /**
     * @inheritdoc
     */


    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Epsnew::className(), ['EPSID' => 'project_id']);
    }

    /**
     * دریافت لیست وضعیت‌های فعال
     * @return array
     */
    public static function getActiveStatuses()
    {
        return self::find()
            ->where(['is_active' => 1])
            ->orderBy(['status_name' => SORT_ASC])
            ->all();
    }

    /**
     * دریافت لیست وضعیت‌های یک پروژه
     * @param int $projectId
     * @return array
     */
    public static function getStatusesByProject($projectId)
    {
        return self::find()
            ->where(['project_id' => $projectId])
            ->andWhere(['is_active' => 1])
            ->orderBy(['status_name' => SORT_ASC])
            ->all();
    }

    /**
     * @return string وضعیت فعال/غیرفعال به صورت متنی
     */
    public function getIsActiveLabel()
    {
        return $this->is_active ? 'فعال' : 'غیرفعال';
    }

    /**
     * @return array لیست وضعیت‌های فعال/غیرفعال برای DropDown
     */
    public static function getIsActiveList()
    {
        return [
            1 => 'فعال',
            0 => 'غیرفعال',
        ];
    }
}