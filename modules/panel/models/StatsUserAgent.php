<?php

namespace app\modules\panel\models;

use yii\db\ActiveRecord;

/**
 * StatsUserAgent model
 *
 * @property integer $id
 * @property string $ua
 * @property string $md5
 */
class StatsUserAgent extends ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%stats_user_agent}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'ua', 'md5'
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
     * @return StatsUserAgentQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new StatsUserAgentQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }
}