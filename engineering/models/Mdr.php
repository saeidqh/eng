<?php

namespace app\modules\engineering\models;

use Yii;
use app\modules\wbs\models\Epsnew;

/**
 * This is the model class for table "eng_table_mdr".
 *
 * @property integer $mdr_id
 * @property integer $project_id
 * @property string $doc_number
 * @property string $description
 * @property string $doc_type
 * @property string $area
 * @property string $unit
 * @property string $train
 * @property string $stage
 * @property string $discipline
 * @property string $responsible
 * @property string $subcontractor
 * @property string $revision_type
 * @property string $weight
 * @property string $man_hours
 * @property string $first_rtv
 * @property string $final_rtv
 * @property string $first_issue_date
 * @property string $final_issue_date
 * @property string $material_date
 * @property string $hold_in_first_description
 * @property string $hold_in_final_description
 * @property string $remark
 * @property string $current_revision
 * @property string $current_status
 * @property integer $created_by
 * @property string $created_at
 * @property integer $updated_by
 * @property string $updated_at
 * @property integer $is_deleted
 *
 * @property Epsnew $project
 */
class Mdr extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public $import_file;
    public static function tableName()
    {
        return 'eng_table_mdr';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['project_id', 'doc_number'], 'required'],
            [['project_id', 'created_by', 'updated_by', 'is_deleted'], 'integer'],
            [['description', 'hold_in_first_description', 'hold_in_final_description', 'remark'], 'string'],
            [['weight', 'man_hours'], 'number'],
            [['first_rtv', 'final_rtv', 'first_issue_date', 'final_issue_date', 'material_date', 'created_at', 'updated_at'], 'safe'],
            [['doc_number'], 'string', 'max' => 100],
            [['doc_type', 'area', 'unit', 'train', 'stage', 'discipline', 'responsible', 'subcontractor', 'revision_type'], 'string', 'max' => 255],
            [['current_revision'], 'string', 'max' => 20],
            [['current_status'], 'string', 'max' => 50],
            [['project_id'], 'exist', 'skipOnError' => true, 'targetClass' => Epsnew::className(), 'targetAttribute' => ['project_id' => 'EPSID']],
             [['import_file'], 'file', 'skipOnEmpty' => true, 'extensions' => ['xlsx', 'xls'], 'maxSize' => 5 * 1024 * 1024],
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
     * قبل از ذخیره
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                $this->created_by = Yii::$app->user->id ?? null;
                $this->created_at = date('Y-m-d H:i:s');
            } else {
                $this->updated_by = Yii::$app->user->id ?? null;
                $this->updated_at = date('Y-m-d H:i:s');
            }
            return true;
        }
        return false;
    }

    /**
     * دریافت وضعیت به صورت برچسب
     */
    public function getStatusLabel()
    {
        $statuses = [
            'pending' => 'در انتظار',
            'in_progress' => 'در حال تولید',
            'completed' => 'تکمیل شده',
            'cancelled' => 'لغو شده',
        ];
        return $statuses[$this->current_status] ?? $this->current_status;
    }
    // در models/Mdr.php

public function getLastRevision()
{
    return $this->hasOne(Revision::className(), ['mdr_id' => 'mdr_id'])
        ->orderBy(['revision_no' => SORT_DESC]);
}
}