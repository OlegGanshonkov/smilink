<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "{{%user_info}}".
 *
 * @property int|null $user_id ID пользователя
 * @property int|null $age Возраст
 * @property string|null $patronymic Отчество
 * @property string|null $last_name Фамилия
 * @property string|null $first_name Имя
 * @property string|null $phone Телефон
 *
 * @property User $user
 */
class UserInfo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user_info}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'age'], 'integer'],
            [
                'phone',
                'required'
            ],
            [
                [
                    'patronymic',
                    'last_name',
                    'first_name',
                    'phone',
                ],
                'string',
                'max' => 100
            ],
            [
                [
                    'age'
                ],
                'number',
                'max' => 100,
            ],
            [
                [
                    'user_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'user_id' => 'id'
                ]
            ],
            [
                'phone',
                'match',
                'pattern' => '/^\+\d \(\d{3}\) \d{3}-\d{4}$/',
                'message' => 'телефон должен быть указан в формате +7 (900) 123-4567',
            ],
            [['user_id'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'user_id' => 'ID пользователя',
            'age' => 'Возраст',
            'patronymic' => 'Отчество',
            'last_name' => 'Фамилия',
            'first_name' => 'Имя',
            'phone' => 'Телефон',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
}
