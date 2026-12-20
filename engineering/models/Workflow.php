<?php

namespace app\modules\engineering\models;

use Yii;

class Workflow extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'eng_table_workflow_eng';
    }

    public function rules()
    {
        return [
            [['flow_code', 'description', 'type'], 'required'],
            [['step_order', 'is_active'], 'integer'],
            [['type'], 'string', 'max' => 20],
            [['flow_code'], 'string', 'max' => 50],
            [['description'], 'string', 'max' => 255],
            [['flow_code'], 'unique'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'flow_id' => 'شناسه',
            'flow_code' => 'کد مرحله',
            'description' => 'توضیح',
            'type' => 'نوع گردش کار',
            'step_order' => 'ترتیب',
            'is_active' => 'فعال',
        ];
    }

    public function getObsAccess()
    {
        return $this->hasMany(ObsWorkflow::className(), ['flow_id' => 'flow_id']);
    }

    /**
     * دریافت مرحله بعدی بر اساس نوع گردش کار
     */
    public function getNextFlow($type)
    {
        return Workflow::find()
            ->where(['type' => $type])
            ->andWhere(['>', 'step_order', $this->step_order])
            ->andWhere(['is_active' => 1])
            ->orderBy(['step_order' => SORT_ASC])
            ->one();
    }
}