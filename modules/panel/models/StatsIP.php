<?php

namespace app\modules\panel\models;

/**
 * StatsIP model
 *
 * @property integer $id
 * @property string $ip
 */
class StatsIP extends StatsActiveRecord
{
    /**
     * @var string
     */
    protected $ip;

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
                'ip',
                'required'
            ],
            [
                'ip',
                'ip'
            ],
            [
                'ip',
                'filter',
                'filter' => function ($value) {
                    return inet_pton($value);
                },
            ],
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
     * @return string
     */
    public function getIp()
    {
        return inet_pton($this->ip);
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }
}