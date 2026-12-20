<?php

namespace app\modules\engineering\models;

use Yii;
use app\modules\wbs\models\Epsnew;

/**
 * This is the model class for table "eng_table_area_eng".
 *
 * @property integer $area_id
 * @property integer $project_id
 * @property string $area_name
 * @property string $description
 *
 * @property EpsTableEps $project
 */
class Area extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'eng_table_area_eng';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['project_id', 'area_name'], 'required'],
            [['project_id'], 'integer'],
            [['description'], 'string'],
            [['area_name'], 'string', 'max' => 255],
            [['project_id'], 'exist', 'skipOnError' => true, 'targetClass' => Epsnew::className(), 'targetAttribute' => ['project_id' => 'EPSID']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'area_id' => 'Area ID',
            'project_id' => 'Project ID',
            'area_name' => 'Area Name',
            'description' => 'Description',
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
