<?php

namespace app\modules\engineering\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\engineering\models\Review;
use app\modules\engineering\models\Revision;
use app\modules\engineering\models\RevisionSearch;
use app\modules\engineering\models\Task;
use app\modules\engineering\models\Mdr;

class RevisionSearch extends Revision
{
    public $doc_number;
    public $project_title;
    public $discipline;

    public function rules()
    {
        return [
            [['revision_id', 'mdr_id'], 'integer'],
            [['revision_no', 'status', 'doc_number', 'project_title', 'discipline'], 'safe'],
        ];
    }

    public function search($params)
    {
        $query = Revision::find()
            ->joinWith('mdr')
            ->joinWith('mdr.project');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['created_at' => SORT_DESC],
                'attributes' => [
                    'revision_id',
                    'revision_no',
                    'status',
                    'doc_number' => [
                        'asc' => ['eng_table_mdr.doc_number' => SORT_ASC],
                        'desc' => ['eng_table_mdr.doc_number' => SORT_DESC],
                    ],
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

        $query->andFilterWhere([
            'revision_id' => $this->revision_id,
            'mdr_id' => $this->mdr_id,
        ]);

        $query->andFilterWhere(['like', 'revision_no', $this->revision_no])
            ->andFilterWhere(['like', 'status', $this->status])
            ->andFilterWhere(['like', 'eng_table_mdr.doc_number', $this->doc_number])
            ->andFilterWhere(['like', 'eng_table_mdr.discipline', $this->discipline])
            ->andFilterWhere(['like', 'eps_table_eps.EPSTitle', $this->project_title]);

        return $dataProvider;
    }
}