<?php

namespace app\modules\engineering\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\engineering\models\Train;
use app\modules\wbs\models\Epsnew;

/**
 * TrainSearch represents the model behind the search form about `app\modules\engineering\models\Train`.
 */
class TrainSearch extends Train
{
    public $project_title;  // فیلد برای جستجوی نام پروژه

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['train_id', 'project_id'], 'integer'],
            [['train_name', 'description', 'project_title'], 'safe'],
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
        $query = Train::find();

        // جوین با جدول پروژه برای جستجوی نام
        $query->joinWith(['project']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'train_id',
                    'train_name',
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

        // فیلترهای دقیق (برابر)
        $query->andFilterWhere([
            'train_id' => $this->train_id,
            'project_id' => $this->project_id,
        ]);

        // فیلترهای LIKE (جستجوی متنی)
        $query->andFilterWhere(['like', 'train_name', $this->train_name])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'eps_table_eps.EPSTitle', $this->project_title]);

        return $dataProvider;
    }
}