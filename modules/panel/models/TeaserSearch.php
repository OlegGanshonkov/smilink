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
     * @var array
     */
    public $exclude;

    /**
     * Флаг показывающий есть тестовый тизер или нет
     * @var bool
     */
    public $hasTest = false;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'status', 'category', 'company', 'created_at', 'updated_at', 'blockType'], 'integer'],
            [['name', 'exclude'], 'safe'],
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
     * @param bool $company
     * @return mixed
     */
    public function searchFront($company = false)
    {
        $query = Teaser::find();

        switch ($this->blockType) {
            case Teaser::BLOCK_TYPE_LEFT:
                $query->orderBy(['teaser.ctr' => SORT_DESC]);
                $query->where(['not in', 'teaser.id', $this->exclude]);
                if ($company) {
                    if (
                        isset(Yii::$app->request->queryParams['page']) &&
                        Yii::$app->request->queryParams['page'] == 'fullNews'
                    ) {
                        $query->limit(19);
                    } else {
                        $query->limit(9);
                    }
                } else {
                    $query->limit(4);
                }
                break;
            case self::BLOCK_TYPE_TOP_RIGHT:
                $query->orderBy(['teaser.id' => SORT_ASC]);
                $query->where(['not in', 'teaser.id', $this->exclude]);
                if ($company) {
                    if (
                        isset(Yii::$app->request->queryParams['page'])
                        && Yii::$app->request->queryParams['page'] == 'fullNews'
                    ) {
                        $query->limit(20);
                    } else {
                        $query->limit(9);
                    }
                } else {
                    $query->limit(3);
                }
                break;
            case self::BLOCK_TYPE_BOTTOM_RIGHT:
                $query->orderBy(['teaser.id' => SORT_ASC]);
                $query->where(['not in', 'teaser.id', $this->exclude]);
                if ($company) {
                    $query->limit(9);
                } else {
                    $query->limit(7);
                }
                break;
            case Teaser::BLOCK_TYPE_CENTER:
                $query->orderBy(['teaser.ctr' => SORT_DESC]);
                $query->where(['not in', 'teaser.id', $this->exclude]);
                if ($company) {
                    $query->limit(9);
                } else {
                    $query->limit(3);
                }
                break;
            case Teaser::BLOCK_TYPE_BOTTOM_CENTER:
                $query->orderBy(['teaser.ctr' => SORT_DESC]);
                $query->where(['not in', 'teaser.id', $this->exclude]);
                break;
            case Teaser::BLOCK_TYPE_IN_TEXT:
                $query->orderBy(['teaser.id' => SORT_ASC]);
                $query->where(['not in', 'teaser.id', $this->exclude]);
                $query->limit(5);
                break;
        }

        if ($company) {
            $query->andWhere(['in', 'company', $company]);
        }

        $cache = Yii::$app->cache;
        if ($company) {
            if (
                isset(Yii::$app->request->queryParams['page'])
                && Yii::$app->request->queryParams['page'] == 'fullNews'
            ) {
                $key = Teaser::TAG_TEASER_SEARCH_FRONT . $this->blockType . $company .
                    Yii::$app->request->queryParams['page'];
            } else {
                $key = Teaser::TAG_TEASER_SEARCH_FRONT . $this->blockType . $company;
            }
        } else {
            $key = Teaser::TAG_TEASER_SEARCH_FRONT . $this->blockType;
        }

        return $cache->getOrSet($key, function () use ($query) {
            return $query->all();
        }, 0, new TagDependency(['tags' => Teaser::TAG_TEASER_SEARCH_FRONT]));
    }

    /**
     * Поиск тестового тизера. < 1000 показов
     * @return Teaser|null
     */
    public function searchFrontTest()
    {
        $query = Teaser::find();
        $query->where(['<', 'teaser.view', 1000]);
        $query->orderBy(['teaser.view' => SORT_ASC]);

        $cache = Yii::$app->cache;
        $key = Teaser::TAG_TEASER_SEARCH_FRONT_TEST;

        return $cache->getOrSet($key, function () use ($query) {
            return $query->one();
        }, 0, new TagDependency(['tags' => Teaser::TAG_TEASER_SEARCH_FRONT_TEST]));
    }
}
