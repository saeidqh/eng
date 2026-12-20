<?php

namespace app\modules\engineering\models;

use Yii;
use app\modules\wbs\models\Epsnew;
use app\modules\OBS\models\Obsnew;

/**
 * This is the model class for table "eng_table_discipline_eng".
 *
 * @property integer $discipline_id
 * @property integer $project_id
 * @property string $discipline_name
 * @property string $abbreviation
 * @property string $description
 *
 * @property Epsnew $project
 */
class Discipline extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'eng_table_discipline_eng';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['project_id', 'discipline_name'], 'required'],
            [['project_id'], 'integer'],
            [['description'], 'string'],
            [['discipline_name'], 'string', 'max' => 255],
            [['abbreviation'], 'string', 'max' => 50],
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
     * دریافت پروژه کاربر از Session
     */
    public static function getUserProjectId()
    {
        $obsId = Yii::$app->session->get('ObsPosition');
        if (!$obsId) {
            return null;
        }
        
        $obs = Obsnew::find()
            ->where(['obsId' => $obsId])
            ->one();
        
        return $obs ? $obs->ProjectIDRef : null;
    }

    /**
     * بررسی اینکه کاربر ادمین است
     */
    public static function isAdmin()
    {
        return \app\access\AccessControl::isAccess(['obs', 'check' => 'isCandoAdmin', 'errorException' => false]);
    }
}