<?php

namespace app\modules\panel\models;

use yii\base\Model;
use yii\caching\TagDependency;
use yii\data\ActiveDataProvider;
use Yii;

/**
 * TeaserSearch represents the model behind the search form of `app\modules\panel\models\Teaser`.
 */
class TeaserSearch extends Teaser
{
    /**
     * @var int
     */
    public $blockType;

    /**
     * Флаг показывающий есть тестовый тизер или нет
     * @var bool
     */
    public $hasTest = false;

    /**
     * @var int
     */
    public $offset = 0;

    /**
     * @var int
     */
    public $limit = 20;

    /**
     * @var int
     */
    public $infinityOffset = null;

    /**
     * @var int
     */
    public $infinityLimit = null;

    /**
     * @var bool
     */
    public $hideExt = false;

    /**
     * @var array
     */
    public $exclude;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'status', 'category', 'company', 'created_at', 'updated_at', 'blockType'], 'integer'],
            [['name', 'infinityOffset', 'infinityLimit', 'hideExt', 'offset', 'exclude', 'exclude', 'limit'], 'safe'],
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
        $query = Teaser::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['ctr' => SORT_DESC]],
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
            'name' => $this->name,
            'status' => $this->status,
            'category' => $this->category,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name]);

        return $dataProvider;
    }

    /**
     * @param array $params
     * @return mixed
     */
    public function searchFront($params)
    {
        $query = Teaser::find();
        $this->setAttributes($params);

        switch ($this->blockType) {
            case Teaser::BLOCK_TYPE_FULL_NEWS:
            case Teaser::BLOCK_TYPE_NEWS:
                $query->orderBy(['teaser.ctr' => SORT_DESC]);
                $query->where(['not in', 'teaser.id', $this->exclude]);

                if ($this->infinityOffset !== null && $this->infinityLimit !== null) {

                    $query->limit($this->infinityLimit)->offset($this->infinityOffset);
                } elseif ($this->hideExt) {
                    $query->limit($this->limit)->offset($this->offset);
                } else {
                    $query->limit($this->limit);
                }
                break;
            case Teaser::BLOCK_TYPE_AMP:
                $query->orderBy(['teaser.ctr' => SORT_ASC]);
                $query->limit(10)->offset($this->offset);
                break;
        }

        return $query->all();
    }

    /**
     * Поиск тестового тизера. < 1000 показов
     * @return Teaser|null
     */
    public function searchFrontTest()
    {
        $query = Teaser::find();
        $query->where(['<', 'teaser.view', 1000]);
        $query->orderBy(['teaser.id' => SORT_ASC]);

        $cache = Yii::$app->cache;
        $key = Teaser::TAG_TEASER_SEARCH_FRONT_TEST;

        return $cache->getOrSet($key, function () use ($query) {
            return $query->one();
        }, 0, new TagDependency(['tags' => Teaser::TAG_TEASER_SEARCH_FRONT_TEST]));
    }

    /**
     * @return array Teaser
     */
    public function searchFrontHardCode()
    {
        $query = Teaser::find();
        $query->where(['in', 'teaser.id', [732, 733]]);
        return $query->all();
    }

}
