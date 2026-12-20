<?php

namespace app\modules\engineering\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\engineering\models\Mdr;
use app\modules\wbs\models\Epsnew;

/**
 * MdrSearch represents the model behind the search form about `app\modules\engineering\models\Mdr`.
 */
class MdrSearch extends Mdr
{
    public $project_title;
    public $discipline_title;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['mdr_id', 'project_id', 'created_by', 'updated_by', 'is_deleted'], 'integer'],
            [['doc_number', 'description', 'doc_type', 'area', 'unit', 'train', 'stage', 
              'discipline', 'responsible', 'subcontractor', 'revision_type', 'current_revision', 
              'current_status', 'project_title', 'discipline_title'], 'safe'],
            [['weight', 'man_hours'], 'number'],
            [['first_rtv', 'final_rtv', 'first_issue_date', 'final_issue_date', 'material_date'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Mdr::find();

        // جوین با جدول پروژه
        $query->joinWith(['project']);

        // فقط رکوردهای حذف نشده
        $query->andWhere(['is_deleted' => 0]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['mdr_id' => SORT_DESC],
                'attributes' => [
                    'mdr_id',
                    'doc_number',
                    'description',
                    'doc_type',
                    'area',
                    'unit',
                    'train',
                    'stage',
                    'discipline',
                    'responsible',
                    'current_revision',
                    'current_status',
                    'weight',
                    'man_hours',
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

        // فیلترهای دقیق
        $query->andFilterWhere([
            'mdr_id' => $this->mdr_id,
            'project_id' => $this->project_id,
            'weight' => $this->weight,
            'man_hours' => $this->man_hours,
            'first_rtv' => $this->first_rtv,
            'final_rtv' => $this->final_rtv,
            'first_issue_date' => $this->first_issue_date,
            'final_issue_date' => $this->final_issue_date,
            'material_date' => $this->material_date,
            'is_deleted' => 0,
        ]);

        // فیلترهای متنی
        $query->andFilterWhere(['like', 'doc_number', $this->doc_number])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'doc_type', $this->doc_type])
            ->andFilterWhere(['like', 'area', $this->area])
            ->andFilterWhere(['like', 'unit', $this->unit])
            ->andFilterWhere(['like', 'train', $this->train])
            ->andFilterWhere(['like', 'stage', $this->stage])
            ->andFilterWhere(['like', 'discipline', $this->discipline])
            ->andFilterWhere(['like', 'responsible', $this->responsible])
            ->andFilterWhere(['like', 'subcontractor', $this->subcontractor])
            ->andFilterWhere(['like', 'revision_type', $this->revision_type])
            ->andFilterWhere(['like', 'current_revision', $this->current_revision])
            ->andFilterWhere(['like', 'current_status', $this->current_status])
            ->andFilterWhere(['like', 'eps_table_eps.EPSTitle', $this->project_title]);

        return $dataProvider;
    }
}