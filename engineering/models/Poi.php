<?php

namespace app\modules\engineering\models;
use app\modules\wbs\models\Epsnew;

use Yii;

/**
 * This is the model class for table "eng_table_poi_eng".
 *
 * @property integer $poi_id
 * @property integer $project_id
 * @property string $poi_name
 * @property string $description
 * @property string $approve_progress
 * @property string $approve_with_note_progress
 * @property string $rejected_progress
 * @property string $commented_progress
 * @property string $stamped_as_afc_progress
 * @property integer $is_active
 *
 * @property EpsTableEps $project
 */
class Poi extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'eng_table_poi_eng';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['project_id', 'poi_name'], 'required'],
            [['project_id', 'is_active'], 'integer'],
            [['description'], 'string'],
            [['approve_progress', 'approve_with_note_progress', 'rejected_progress', 'commented_progress', 'stamped_as_afc_progress'], 'number'],
            [['poi_name'], 'string', 'max' => 255],
            [['project_id'], 'exist', 'skipOnError' => true, 'targetClass' => Epsnew::className(), 'targetAttribute' => ['project_id' => 'EPSID']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'poi_id' => 'Poi ID',
            'project_id' => 'Project ID',
            'poi_name' => 'Poi Name',
            'description' => 'Description',
            'approve_progress' => 'Approve Progress',
            'approve_with_note_progress' => 'Approve With Note Progress',
            'rejected_progress' => 'Rejected Progress',
            'commented_progress' => 'Commented Progress',
            'stamped_as_afc_progress' => 'Stamped As Afc Progress',
            'is_active' => 'Is Active',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Epsnew::className(), ['EPSID' => 'project_id']);
    }
}
