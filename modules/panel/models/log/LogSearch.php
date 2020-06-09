<?php

namespace app\modules\panel\models\log;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/**
 * Class LogSearch
 * @package app\models\log
 */
class LogSearch extends Log
{
    /**
     * @var integer Timestamp
     */
    public $startTime;
    /**
     * @var integer Timestamp
     */
    public $endTime;


    /**
     * @inheritdoc
     */
    public function init()
    {
        $this->startTime = (new \DateTime('first day of this month'))->setTime(0, 0, 0)->getTimestamp();
        $this->endTime = (new \DateTime('tomorrow'))->getTimestamp() - 1;

        parent::init();
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['level', 'log_time', 'category', 'prefix', 'message'], 'safe'],
            [['log_time'], 'number'],
            [
                ['startTime', 'endTime'],
                'default',
                'value' => null,
            ],
            [
                'startTime',
                'filter',
                'filter' => function ($value) {
                    if (preg_match('/^(\d{2})\.(\d{2})\.(\d{4}) (\d{2}):(\d{2}):(\d{2})$/', $value, $matches)) {
                        return mktime($matches[4], $matches[5], $matches[6], $matches[2], $matches[1], $matches[3]);
                    } else {
                        return (new \DateTime('first day of this month'))->setTime(0, 0, 0)->getTimestamp();
                    }
                },
            ],
            [
                'endTime',
                'filter',
                'filter' => function ($value) {
                    if (preg_match('/^(\d{2})\.(\d{2})\.(\d{4}) (\d{2}):(\d{2}):(\d{2})$/', $value, $matches)) {
                        return mktime($matches[4], $matches[5], $matches[6], $matches[2], $matches[1], $matches[3]);
                    } else {
                        return (new \DateTime('tomorrow'))->getTimestamp() - 1;
                    }
                },
            ],
            [
                'endTime',
                function ($attribute, $params) {
                    if (!empty($this->startTime) && !empty($this->$attribute)) {
                        if ($this->$attribute < $this->startTime) {
                            $this->addError($attribute, "конечная дата не может быть меньше начальной");
                        }
                    }
                },
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return ArrayHelper::merge(
            parent::attributeLabels(),
            [
                'startTime' => 'С',
                'endTime' => 'По',
            ]
        );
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
        $query = Log::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => [
                    'id',
                    'level',
                    'category',
                    'log_time',
                ],
                'defaultOrder' => [
                    'id' => SORT_DESC,
                ],
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            Yii::$app->getSession()->setFlash(
                'error',
                preg_replace('/[\n]+/', '', Html::errorSummary($this, [
                    'header' => 'Исправьте, пожалуйста, следующие ошибки:',
                    'encode' => true,
                ]))
            );
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'level' => $this->level,
        ]);
        $query->andFilterWhere(['>=', 'log_time', $this->startTime]);
        $query->andFilterWhere(['<=', 'log_time', $this->endTime]);
        $query->andFilterWhere(['in', 'category', $this->category])
            ->andFilterWhere(['like', 'prefix', $this->prefix])
            ->andFilterWhere(['like', 'message', $this->message]);

        return $dataProvider;
    }
}
