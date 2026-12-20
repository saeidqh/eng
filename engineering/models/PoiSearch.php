<?php

namespace app\modules\engineering\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\engineering\models\Poi;

/**
 * PoiSearch represents the model behind the search form about `app\modules\engineering\models\Poi`.
 */
class PoiSearch extends Poi
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['poi_id', 'project_id', 'is_active'], 'integer'],
            [['poi_name', 'description'], 'safe'],
            [['approve_progress', 'approve_with_note_progress', 'rejected_progress', 'commented_progress', 'stamped_as_afc_progress'], 'number'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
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
        $query = Poi::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'poi_id' => $this->poi_id,
            'project_id' => $this->project_id,
            'approve_progress' => $this->approve_progress,
            'approve_with_note_progress' => $this->approve_with_note_progress,
            'rejected_progress' => $this->rejected_progress,
            'commented_progress' => $this->commented_progress,
            'stamped_as_afc_progress' => $this->stamped_as_afc_progress,
            'is_active' => $this->is_active,
        ]);

        $query->andFilterWhere(['like', 'poi_name', $this->poi_name])
            ->andFilterWhere(['like', 'description', $this->description]);

        return $dataProvider;
    }
}
