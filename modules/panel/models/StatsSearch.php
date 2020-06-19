<?php

namespace app\modules\panel\models;

use app\components\helpers\ParamsHelper;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use yii\helpers\ArrayHelper;

/**
 * StatsSearch represents the model behind the search form of `app\modules\panel\models\StatsSearch`.
 */
class StatsSearch extends Stats
{
    /**
     * search scenarios
     */
    const SCENARIO_SEARCH_SOURCE   = 'search_source';
    const SCENARIO_SEARCH_CATEGORY = 'search_category';
    const SCENARIO_SEARCH_TARGETS  = 'search_targets';
    const SCENARIO_SEARCH_DATE     = 'search_date';
    const SCENARIO_SEARCH_PARTNER  = 'search_partner';
    const SCENARIO_SEARCH_ITEMS    = 'search_items';

    /**
     * @var string
     */
    public $dateBegin, $dateAfter, $date;

    /**
     * @inheritdoc
     */
    public function init()
    {
        $this->dateBegin = mktime(0, 0, 0);
        $this->dateAfter = mktime(23, 59, 59);

        if (!$this->scenario) {
            $this->scenario = self::SCENARIO_DEFAULT;
        }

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
            [['category', 'dateBegin', 'dateAfter', 'us', 't', 'p', 'scenario', 'uc', 'c', 'v', 'uv'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        $defaultAttr = ['dateBegin', 'dateAfter', 'category', 'us', 't', 'p'];

        return ArrayHelper::merge(
            parent::scenarios(),
            [
                self::SCENARIO_SEARCH_CATEGORY => $defaultAttr,
                self::SCENARIO_SEARCH_PARTNER  => $defaultAttr,
                self::SCENARIO_SEARCH_SOURCE   => $defaultAttr,
                self::SCENARIO_SEARCH_TARGETS  => $defaultAttr,
                self::SCENARIO_SEARCH_DATE     => $defaultAttr,
                self::SCENARIO_SEARCH_ITEMS    => $defaultAttr,
            ]
        );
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
                    'c' => [
                        'asc' => ['c'  => SORT_ASC], 'desc'  => ['c' => SORT_DESC],
                    ],
                    'uc' => [
                        'asc' => ['uc' => SORT_ASC], 'desc' => ['uc' => SORT_DESC],
                    ],
                    'v' => [
                        'asc' => ['v'  => SORT_ASC], 'desc'  => ['v' => SORT_DESC],
                    ],
                    'uv' => [
                        'asc' => ['uv' => SORT_ASC], 'desc' => ['uv' => SORT_DESC],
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
                    ],
                    'p' => [
                        'asc' => ['p' => SORT_ASC], 'desc' => ['p' => SORT_DESC],
                    ],
                    'date' => [
                        'asc' => ['date' => SORT_ASC], 'desc' => ['date' => SORT_DESC],
                    ]
                ],
            ]);
        }

        // calculate
        $query->select([
            'item',
            'category',
            'DATE_FORMAT(FROM_UNIXTIME(`created_at`), \'%Y-%m-%d\') as date',
            'created_at',
            'us',
            't',
            'p',
            'c'  => new Expression('SUM(c)'),
            'uc' => new Expression('SUM(uc)'),
            'v'  => new Expression('SUM(v)'),
            'uv' => new Expression('SUM(uv)'),
        ]);

        switch ($this->scenario) {
            case self::SCENARIO_SEARCH_TARGETS:
                $query->groupBy(
                    't'
                );
                break;
            case self::SCENARIO_SEARCH_SOURCE:
                $query->groupBy(
                    'us'
                );
                break;
            case self::SCENARIO_SEARCH_CATEGORY:
                $query->groupBy(
                    'category'
                );
                break;
            case self::SCENARIO_SEARCH_PARTNER:
                $query->groupBy(
                    'p'
                );
                break;
            case self::SCENARIO_SEARCH_ITEMS:
                $query->groupBy(
                    'item'
                );
                break;
            case self::SCENARIO_SEARCH_DATE:
                $query->groupBy(
                    'date'
                );
                break;
            default:
                $query->groupBy(
                    'item, us, p, t, category, date'
                );
                break;
        }

        /**
         * $onlyQuery нужен для выполнения внешних (других) параметров запроса.
         */
        if (!$onlyQuery) {
            // filtering date
            $query->andFilterWhere(['>=', '[[created_at]]', $this->dateBegin]);
            $query->andFilterWhere(['<=', '[[created_at]]', $this->dateAfter]);

            // grid filtering conditions
            $query->andFilterWhere([
                'category' => $this->category,
                'us' => $this->us,
                't' => $this->t,
                'p' => $this->p,
            ]);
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
            'p'   => 'Партнёры',
        ];
    }

    /**
     * Возвращает mapping: search scenario => label.
     *
     * @param bool $name
     *
     * @return array|mixed
     */
    public static function getSearchGroup($name = false)
    {
        $group = [
            self::SCENARIO_DEFAULT         => 'Выберите группу',
            self::SCENARIO_SEARCH_ITEMS    => 'По записям',
            self::SCENARIO_SEARCH_PARTNER  => 'По партнерам',
            self::SCENARIO_SEARCH_CATEGORY => 'По категориям',
            self::SCENARIO_SEARCH_SOURCE   => 'По источнику',
            self::SCENARIO_SEARCH_TARGETS  => 'По меткам',
            self::SCENARIO_SEARCH_DATE     => 'По дате',
        ];
        if ($name) {
            return $group[$name];
        } else {
            return $group;
        }
    }
}
