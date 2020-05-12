<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * UserSearch represents the model behind the search form of `app\models\UserSearch`.
 */
class UserSearch extends User
{
    public $phone, $last_name, $first_name, $patronymic, $age;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'username', 'created_at', 'updated_at', 'age', 'status'], 'integer'],
            [
                [
                    'username',
                    'phone',
                    'first_name',
                    'patronymic',
                    'last_name',
                    'email'
                ],
                'safe'
            ],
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
        $query = User::find();

        $query->joinWith([
            'info'
        ]);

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
            'email' => $this->email,
            'status' => $this->status,
            'username' => $this->username,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'info.age', $this->age]);
        $query->andFilterWhere(['like', 'info.patronymic', $this->patronymic]);
        $query->andFilterWhere(['like', 'info.last_name', $this->last_name]);
        $query->andFilterWhere(['like', 'info.first_name', $this->first_name]);
        $query->andFilterWhere(['like', 'info.phone', $this->phone]);
        $query->andFilterWhere(['like', 'username',  $this->username]);

        return $dataProvider;
    }
}
