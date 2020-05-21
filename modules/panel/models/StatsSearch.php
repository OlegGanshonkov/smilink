<?php

namespace app\modules\panel\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\Expression;

/**
 * StatsSearch represents the model behind the search form of `app\modules\panel\models\StatsSearch`.
 */
class StatsSearch extends Stats
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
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
        $query = Stats::find();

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
            'id' => $this->id,
        ]);

        $query->select([
            'id' => new Expression('id'),
            'news' => new Expression('news'),
            'totalClicks' => new Expression('SUM(CASE WHEN clicks = 1 THEN 1 ELSE 0 END)'),
            'totalUClicks' => new Expression('SUM(CASE WHEN u_clicks = 1 THEN 1 ELSE 0 END)'),
            'totalViews' => new Expression('SUM(CASE WHEN views = 1 THEN 1 ELSE 0 END)'),
            'totalUViews' => new Expression('SUM(CASE WHEN u_views = 1 THEN 1 ELSE 0 END)'),
        ]);

        // group by news
        $query->groupBy(
            'news'
        );

        return $dataProvider;
    }
}
