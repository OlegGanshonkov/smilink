<?php

namespace app\modules\panel\models;

use yii\helpers\ArrayHelper;

/**
 * StatsTarget model
 *
 * @property integer $id
 * @property string $name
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
     * List of partners
     * @return array
     */
    public static function partners()
    {
        $partners = [];
        $targets = ArrayHelper::map(StatsTarget::find()->all(), 'id', 'name');
        foreach ($targets as $key => $target){
            $partner = ArrayHelper::getValue(explode('_id', $target), 0);
            if ($partner){
                $partners[$partner][] = $key;
            }
        }
        foreach ($partners as $key => $partner){
            $partners[$key] = implode(',', $partner);
        }

        return array_flip($partners);
    }
}