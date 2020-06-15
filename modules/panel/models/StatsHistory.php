<?php

namespace app\modules\panel\models;

/**
 * StatsHistory model
 *
 * @property integer $id
 * @property integer $item ID целевой записи
 * @property string $category Категория
 * @property integer $v Просмотр
 * @property integer $uv Уникальный просмотр
 * @property integer $c Клик
 * @property integer $uc Уникальные клик
 * @property integer $created_at
 *
 * @property Model $recordItem
 */
class StatsHistory extends StatsActiveRecord
{
    /**
     * Имя категорий
     */
    const ITEM_CATEGORY_NEWS = 'news';
    const ITEM_CATEGORY_FULL_NEWS = 'full_news';
    const ITEM_CATEGORY_TEASER = 'teaser';

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%stats_history}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'created_at'
                ],
                'required'
            ],
            [
                [
                    'c', 'uc', 'v', 'uv'
                ],
                'default',
                'value' => false
            ],
            [
                'category',
                'in',
                'range' => [
                    self::ITEM_CATEGORY_NEWS,
                    self::ITEM_CATEGORY_FULL_NEWS,
                    self::ITEM_CATEGORY_TEASER,
                ],
            ],
            [
                'us',
                'exist',
                'targetClass' => StatsUTMSource::class,
                'targetAttribute' => 'id',
            ],
            [
                't',
                'exist',
                'targetClass' => StatsTarget::class,
                'targetAttribute' => 'id',
            ],
            [
                ['ctr', 'us', 't'],
                'safe'
            ]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'news' => 'ID новости',
            'v'  => 'Показы',
            'uv' => 'Уник. показы',
            'c'  => 'Клики',
            'uc' => 'Уник. клики',
        ];
    }

    /**
     * {@inheritdoc}
     * @return StatsHistoryQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new StatsHistoryQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }
}