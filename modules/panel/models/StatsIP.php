<?php

namespace app\modules\panel\models;

use yii\db\ActiveRecord;

/**
 * StatsIP model
 *
 * @property integer $id
 * @property string $ip
 */
class StatsIP extends ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%stats_ips}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'ip'
                ],
                'required'
            ]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'ip' => 'IP адрес',
        ];
    }

    /**
     * {@inheritdoc}
     * @return StatsIPQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new StatsIPQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }
}