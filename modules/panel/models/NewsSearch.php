<?php

namespace app\modules\panel\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\caching\TagDependency;

/**
 * NewsSearch represents the model behind the search form of `app\modules\panel\models\NewsSearch`.
 */
class NewsSearch extends News
{
    /**
     * @var int
     */
    public $blockType;

    /**
     * @var int
     */
    public $company;

    /**
     * Список id новостей которые уже выбраны для других блоков. Исключаем повторы.
     * @var array
     */
    public $exclude = [];

    /**
     * @var string
     */
    public $searchValue = '';

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'created_at', 'updated_at', 'status', 'category', 'blockType', 'company'], 'integer'],
            [['name',], 'safe'],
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
        $query = News::find();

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
            'status' => $this->status,
            'category' => $this->category,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        if ($this->company) {
            $query->joinWith('companyRelation')->andWhere([NewsCompanyRelation::tableName() . '.company' => $this->company]);
        }

        $query->andFilterWhere(['like', 'name', $this->name]);

        return $dataProvider;
    }

    /**
     *
     * @return array
     */
    public function searchFront()
    {
        $query = News::find();

        $query->andFilterWhere([
            'category' => $this->category,
        ]);

        $query->andWhere(['not in', 'id', $this->exclude]);

        switch ($this->blockType) {
            case News::BLOCK_TYPE_TOP:
                $query->orderBy(['ctr' => SORT_DESC]);
                $query->limit(3);
                break;
            case News::BLOCK_TYPE_LEFT:
                $query->orderBy(['id' => SORT_DESC]);
                $query->limit(6);
                break;
            case News::BLOCK_TYPE_RIGHT:
                $query->orderBy(['ctr' => SORT_DESC]);
                $query->limit(7);
                break;
            case News::BLOCK_TYPE_BOTTOM:
                $query->orderBy(['ctr' => SORT_DESC]);
                $query->limit(3);
                break;
            case News::BLOCK_TYPE_LAST:
                $query->orderBy(['id' => SORT_DESC]);
                $query->limit(8);
                break;
        }

        $cache = Yii::$app->cache;
        $key = News::TAG_NEWS_SEARCH_FRONT . $this->blockType;

        return $cache->getOrSet($key, function () use ($query) {
            return $query->all();
        }, 0, new TagDependency(['tags' => self::TAG_NEWS_SEARCH_FRONT]));
    }

    /**
     *
     * @param array $params
     * @return ActiveDataProvider
     */
    public function searchFrontSearch($params)
    {
        $query = News::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['like', 'content', $this->searchValue]);

        return $dataProvider;
    }
}
