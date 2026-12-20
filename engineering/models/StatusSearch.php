<?php

namespace app\modules\engineering\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\engineering\models\Status;
use app\modules\wbs\models\Epsnew;

/**
 * StatusSearch represents the model behind the search form about `app\modules\engineering\models\Status`.
 */
class StatusSearch extends Status
{
    public $project_title;  // فیلد برای جستجوی نام پروژه

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['status_id', 'project_id', 'is_active'], 'integer'],
            [['status_name', 'description', 'project_title'], 'safe'],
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
        $query = Status::find();

        // جوین با جدول پروژه برای جستجوی نام
        $query->joinWith(['project']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'status_id',
                    'status_name',
                    'description',
                    'is_active',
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
            'status_id' => $this->status_id,
            'project_id' => $this->project_id,
            'is_active' => $this->is_active,
        ]);

        // فیلترهای LIKE (جستجوی متنی)
        $query->andFilterWhere(['like', 'status_name', $this->status_name])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'eps_table_eps.EPSTitle', $this->project_title]);

        return $dataProvider;
    }
}