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

        $query->cache(3600)->select([
            'id' => new Expression('id'),
            'item' => new Expression('item'),
            'totalC' => new Expression('SUM(CASE WHEN c = 1 THEN 1 ELSE 0 END)'),
            'totalUC' => new Expression('SUM(CASE WHEN uc = 1 THEN 1 ELSE 0 END)'),
            'totalV' => new Expression('SUM(CASE WHEN v = 1 THEN 1 ELSE 0 END)'),
            'totalUV' => new Expression('SUM(CASE WHEN uv = 1 THEN 1 ELSE 0 END)'),
        ]);

        // group by item
        $query->groupBy(
            'item'
        );

        return $dataProvider;
    }
}
