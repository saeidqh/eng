<?php

namespace app\modules\engineering\models;

use Yii;
use app\modules\wbs\models\Epsnew;

/**
 * This is the model class for table "eng_table_train_eng".
 *
 * @property integer $train_id
 * @property integer $project_id
 * @property string $train_name
 * @property string $description
 *
 * @property EpsTableEps $project
 */
class Train extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'eng_table_train_eng';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['project_id', 'train_name'], 'required'],
            [['project_id'], 'integer'],
            [['description'], 'string'],
            [['train_name'], 'string', 'max' => 255],
            [['project_id'], 'exist', 'skipOnError' => true, 'targetClass' => Epsnew::className(), 'targetAttribute' => ['project_id' => 'EPSID']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'train_id' => 'Train ID',
            'project_id' => 'Project ID',
            'train_name' => 'Train Name',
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
