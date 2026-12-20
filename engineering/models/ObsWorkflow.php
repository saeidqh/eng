<?php

namespace app\modules\engineering\models;

use Yii;
use app\modules\OBS\models\Obsnew;

class ObsWorkflow extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'eng_table_obs_workflow';
    }

    public function rules()
    {
        return [
            [['flow_id', 'obs_id_ref'], 'required'],
            [['flow_id', 'obs_id_ref', 'can_view', 'can_action'], 'integer'],
            [['flow_id'], 'exist', 'skipOnError' => true, 'targetClass' => Workflow::className(), 'targetAttribute' => ['flow_id' => 'flow_id']],
            [['obs_id_ref'], 'exist', 'skipOnError' => true, 'targetClass' => Obsnew::className(), 'targetAttribute' => ['obs_id_ref' => 'obsId']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'flow_id' => 'مرحله گردش کار',
            'obs_id_ref' => 'OBS',
            'can_view' => 'دسترسی مشاهده',
            'can_action' => 'دسترسی اقدام',
        ];
    }

    public function getFlow()
    {
        return $this->hasOne(Workflow::className(), ['flow_id' => 'flow_id']);
    }

    public function getObs()
    {
        return $this->hasOne(Obsnew::className(), ['obsId' => 'obs_id_ref']);
    }
}