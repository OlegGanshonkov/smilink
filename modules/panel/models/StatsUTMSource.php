<?php

namespace app\modules\panel\models;

/**
 * StatsUTMSource model
 *
 * @property integer $id
 * @property string $name
 */
class StatsUTMSource extends StatsActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%stats_utm_source}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'name'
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
        ];
    }

    /**
     * {@inheritdoc}
     * @return StatsUTMSourceQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new StatsUTMSourceQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }
}