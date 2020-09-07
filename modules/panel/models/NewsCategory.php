<?php

namespace app\modules\panel\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

/**
 * NewsCategory model
 *
 * @property integer $id
 * @property integer $name
 * @property integer $url
 * @property integer $content
 * @property integer $anons
 * @property integer $created_at
 * @property integer $updated_at
 */
class NewsCategory extends ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%news_category}}';
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::className(),
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'name',
                    'url'

                ],
                'required',
            ],
            [
                'url',
                'unique'
            ],
            [
                [
                    'content',
                    'anons',
                ],
                'safe'
            ],
            [['anons'], 'default', 'value'=> '-']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Наименование',
            'content' => 'Содержимое',
            'url' => 'URL категории',
        ];
    }

    /**
     * {@inheritdoc}
     * @return NewsCategoryQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new NewsCategoryQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * @return array
     */
    public static function getFilter()
    {
        return ArrayHelper::map(NewsCategory::find()->asArray()->all(), 'id', 'name');
    }
}