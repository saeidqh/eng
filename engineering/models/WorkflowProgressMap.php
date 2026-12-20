<?php

namespace app\modules\engineering\models;

use Yii;
use app\modules\wbs\models\Epsnew;

class WorkflowProgressMap extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'eng_table_workflow_progress_map';
    }

    public function rules()
    {
        return [
            [['flow_id', 'progress_percent'], 'required'],
            [['project_id', 'contract_level', 'flow_id', 'is_active'], 'integer'],
            [['progress_percent'], 'number', 'min' => 0, 'max' => 100],

            ['contract_level', 'in', 'range' => [2, 3]],

            [
                ['flow_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => Workflow::class,
                'targetAttribute' => ['flow_id' => 'flow_id']
            ],
            [
                ['project_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => Epsnew::class,
                'targetAttribute' => ['project_id' => 'EPSID']
            ],

            ['is_active', 'default', 'value' => 1],

            ['project_id', 'validateProjectOrContractLevel'],
            ['flow_id', 'validateDuplicateMapping'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'شناسه',
            'project_id' => 'پروژه',
            'contract_level' => 'سطح قرارداد',
            'flow_id' => 'مرحله گردش کار',
            'progress_percent' => 'درصد پیشرفت',
            'is_active' => 'وضعیت',
        ];
    }

    public function getProject()
    {
        return $this->hasOne(Epsnew::class, ['EPSID' => 'project_id']);
    }

    public function getFlow()
    {
        return $this->hasOne(Workflow::class, ['flow_id' => 'flow_id']);
    }

public static function getProjectList()
{
    return Epsnew::find()
        ->select(['EPSID', 'EPSTitle as project_title'])  // ← اصلاح
        ->orderBy(['EPSTitle' => SORT_ASC])
        ->indexBy('EPSID')
        ->column();
}

    public static function getContractLevelList()
    {
        return [
            2 => 'دو سطحی',
            3 => 'سه سطحی',
        ];
    }

    public static function getActiveStatusList()
    {
        return [
            1 => 'فعال',
            0 => 'غیرفعال',
        ];
    }

    public function validateProjectOrContractLevel($attribute, $params)
    {
        if (empty($this->project_id) && empty($this->contract_level)) {
            $this->addError('project_id', 'یا پروژه را انتخاب کنید یا سطح قرارداد را مشخص کنید.');
            $this->addError('contract_level', 'یا پروژه را انتخاب کنید یا سطح قرارداد را مشخص کنید.');
        }
    }

    public function validateDuplicateMapping($attribute, $params)
    {
        $query = self::find()->where(['flow_id' => $this->flow_id]);

        if (!empty($this->project_id)) {
            $query->andWhere(['project_id' => $this->project_id]);
        } else {
            $query->andWhere(['project_id' => null, 'contract_level' => $this->contract_level]);
        }

        if (!$this->isNewRecord) {
            $query->andWhere(['<>', 'id', $this->id]);
        }

        if ($query->exists()) {
            $this->addError('flow_id', 'برای این مرحله قبلاً درصد پیشرفت تعریف شده است.');
        }
    }

    public static function resolveProgressPercent($projectId, $contractLevel, $flowId)
    {
        $projectMap = self::find()
            ->where([
                'project_id' => $projectId,
                'flow_id' => $flowId,
                'is_active' => 1,
            ])
            ->one();

        if ($projectMap) {
            return (float)$projectMap->progress_percent;
        }

        $defaultMap = self::find()
            ->where([
                'project_id' => null,
                'contract_level' => $contractLevel,
                'flow_id' => $flowId,
                'is_active' => 1,
            ])
            ->one();

        if ($defaultMap) {
            return (float)$defaultMap->progress_percent;
        }

        return 0;
    }
}