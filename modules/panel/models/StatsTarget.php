<?php

namespace app\modules\panel\models;

/**
 * StatsTarget model
 *
 * @property integer $id
 * @property string $name
 *
 * @property Stats $stats
 * @property Stats $stat
 */
class StatsTarget extends StatsActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%stats_target}}';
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
     * @return StatsTargetQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new StatsTargetQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStats()
    {
        return $this->hasMany(
            Stats::class, ['t' => 'id']
        );
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStat()
    {
        return $this->hasOne(
            Stats::class, ['t' => 'id']
        );
    }
}