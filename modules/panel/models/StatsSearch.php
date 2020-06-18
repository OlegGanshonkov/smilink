<?php

namespace app\modules\panel\models;

use app\components\helpers\ParamsHelper;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\Expression;

/**
 * StatsSearch represents the model behind the search form of `app\modules\panel\models\StatsSearch`.
 */
class StatsSearch extends Stats
{
    /**
     * @var string
     */
    public $dateBegin, $dateAfter;

    /**
     * @var string
     */
    public $partners;

    /**
     * @var string
     */
    public $searchAttribute;

    /**
     * @inheritdoc
     */
    public function init()
    {
        $this->dateBegin = mktime(0, 0, 0);
        $this->dateAfter = mktime(23, 59, 59);

        parent::init();
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [
                'dateBegin',
                'filter',
                'filter' => function ($value) {
                    if (preg_match('/^(\d{2})\.(\d{2})\.(\d{4}) (\d{2}):(\d{2})$/', $value, $matches)) {
                        return mktime($matches[4], $matches[5], 0, $matches[2], $matches[1], $matches[3]);
                    } elseif (preg_match('/^(\d{2})\.(\d{2})\.(\d{4})$/', $value, $matches)) {
                        return mktime(0, 0, 0, $matches[2], $matches[1], $matches[3]);
                    } else {
                        return mktime(0, 0, 0);
                    }
                },
            ],
            [
                'dateAfter',
                'filter',
                'filter' => function ($value) {
                    if (preg_match('/^(\d{2})\.(\d{2})\.(\d{4}) (\d{2}):(\d{2})$/', $value, $matches)) {
                        return mktime($matches[4], $matches[5], 59, $matches[2], $matches[1], $matches[3]);
                    } elseif (preg_match('/^(\d{2})\.(\d{2})\.(\d{4})$/', $value, $matches)) {
                        return mktime(23, 59, 59, $matches[2], $matches[1], $matches[3]);
                    } else {
                        return mktime(23, 59, 59);
                    }
                },
            ],
            [['category', 'dateBegin', 'dateAfter', 'us', 't', 'partners'], 'safe'],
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
     * @param boolean $onlyQuery
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params, $onlyQuery = false)
    {
        $query = Stats::find();

        if (!$onlyQuery) {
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

            // sorting
            $dataProvider->setSort([
                'attributes' => [
                    'totalC' => [
                        'asc' => ['totalC'  => SORT_ASC], 'desc'  => ['totalC' => SORT_DESC],
                    ],
                    'totalUC' => [
                        'asc' => ['totalUC' => SORT_ASC], 'desc' => ['totalUC' => SORT_DESC],
                    ],
                    'totalV' => [
                        'asc' => ['totalV'  => SORT_ASC], 'desc'  => ['totalV' => SORT_DESC],
                    ],
                    'totalUV' => [
                        'asc' => ['totalUV' => SORT_ASC], 'desc' => ['totalUV' => SORT_DESC],
                    ],
                    'item' => [
                        'asc' => ['item' => SORT_ASC], 'desc' => ['item' => SORT_DESC],
                    ],
                    'category' => [
                        'asc' => ['category' => SORT_ASC], 'desc' => ['category' => SORT_DESC],
                    ],
                    'us' => [
                        'asc' => ['us' => SORT_ASC], 'desc' => ['us' => SORT_DESC],
                    ],
                    't' => [
                        'asc' => ['t' => SORT_ASC], 'desc' => ['t' => SORT_DESC],
                    ]
                ],
            ]);
        }

        if (!$this->searchAttribute) {
            // calculate
            $query->select([
                'item',
                'category',
                '(
                    CASE 
                        WHEN category = "news" THEN "news"
                        WHEN category = "full_news" THEN "news"
                        ELSE category
                    END                    
                ) as groupCategory',
                'created_at',
                'us',
                't',
                'c'  => new Expression('SUM(c)'),
                'uc' => new Expression('SUM(uc)'),
                'v'  => new Expression('SUM(v)'),
                'uv' => new Expression('SUM(uv)'),
            ]);

            // group by item and category
            $query->groupBy(
                'item, us, groupCategory'
            );
        } else {
            $query->select([
                "$this->searchAttribute" => new Expression("SUM($this->searchAttribute)"),
            ]);

            // group by item and category
            $query->groupBy(
                'item, us, category'
            );
        }



        if (!$onlyQuery) {
            // filtering date
            $query->andFilterWhere(['>=', '[[created_at]]', $this->dateBegin]);
            $query->andFilterWhere(['<=', '[[created_at]]', $this->dateAfter]);

            // grid filtering conditions
            $query->andFilterWhere([
                'category' => $this->category,
                'us' => $this->us,
            ]);

            if($this->partners){
                $query->andWhere(['in', 't', explode(',', $this->partners)]);
            } else {
                $query->andFilterWhere([
                    't' => $this->t,
                ]);
            }

            //var_dump($query->prepare(\Yii::$app->db->queryBuilder)->createCommand()->rawSql);
            //exit();
            //die;

            // caching
            $query->cache(
                ParamsHelper::getParam('stat_cache_dependency_time')
            );
        } else {
            return $query;
        }
        return $dataProvider;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'dateBegin' => 'Дата с',
            'dateAfter' => 'Дата по',
            'category'  => 'Категория',
            'us'  => 'UTM источник',
            't'   => 'Метка',
            'partners'   => 'Партнёры',
        ];
    }
}
