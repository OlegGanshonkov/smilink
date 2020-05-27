<?php

namespace app\modules\panel\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

/**
 * SiteMap model
 *
 * @property integer $id
 * @property string $class
 * @property string $item
 * @property integer $priority
 * @property integer $changefreq
 * @property integer $created_at
 * @property integer $updated_at
 */
class SiteMap extends ActiveRecord
{
    const CHANGEFREQ = 'always';
    const PRIORITY = 0.5;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%site_map}}';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return ArrayHelper::merge(
            parent::behaviors(),
            [
                'timestamp' => [
                    'class' => TimestampBehavior::class,
                ]
            ]
        );
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'class', 'item'
                ],
                'required'
            ],
            [
                ['priority', 'changefreq'],
                'safe'
            ]
        ];
    }

    /**
     * {@inheritdoc}
     * @return SiteMapQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new SiteMapQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }
}