<?php

namespace app\modules\engineering\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\engineering\models\Area;
use app\modules\wbs\models\Epsnew;

/**
 * AreaSearch represents the model behind the search form about `app\modules\engineering\models\Area`.
 */
class AreaSearch extends Area
{
    public $project_title;  // <-- فیلد جدید برای جستجوی نام پروژه

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['area_id'], 'integer'],
            [['area_name', 'description', 'project_title'], 'safe'],  // <-- project_title رو اضافه کن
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
        $query = Area::find();

        // جوین با جدول پروژه برای جستجوی نام
        $query->joinWith(['project']);  // <-- این خط رو اضافه کن

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'area_id',
                    'area_name',
                    'description',
                    'project_title' => [  // <-- برای مرتب‌سازی بر اساس نام پروژه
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
            'area_id' => $this->area_id,
        ]);

        // فیلترهای LIKE (جستجوی متنی)
        $query->andFilterWhere(['like', 'area_name', $this->area_name])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'eps_table_eps.EPSTitle', $this->project_title]);  // <-- جستجو در نام پروژه

        return $dataProvider;
    }
}