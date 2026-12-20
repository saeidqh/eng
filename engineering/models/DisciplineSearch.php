<?php

namespace app\modules\engineering\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\engineering\models\Discipline;
use app\modules\wbs\models\Epsnew;

class DisciplineSearch extends Discipline
{
    public $project_title;

    public function rules()
    {
        return [
            [['discipline_id', 'project_id'], 'integer'],
            [['discipline_name', 'abbreviation', 'description', 'project_title'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Discipline::find();

        // جوین با جدول پروژه
        $query->joinWith(['project']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'discipline_id',
                    'discipline_name',
                    'abbreviation',
                    'description',
                    'project_title' => [
                        'asc' => ['eps_table_eps.EPSTitle' => SORT_ASC],
                        'desc' => ['eps_table_eps.EPSTitle' => SORT_DESC],
                    ],
                ],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // اگر ادمین نیست، فقط پروژه خودش را ببیند
        if (!Discipline::isAdmin()) {
            $projectId = Discipline::getUserProjectId();
            if ($projectId) {
                $query->andWhere(['project_id' => $projectId]);
            }
        }

        $query->andFilterWhere([
            'discipline_id' => $this->discipline_id,
            'project_id' => $this->project_id,
        ]);

        $query->andFilterWhere(['like', 'discipline_name', $this->discipline_name])
            ->andFilterWhere(['like', 'abbreviation', $this->abbreviation])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'eps_table_eps.EPSTitle', $this->project_title]);

        return $dataProvider;
    }
}