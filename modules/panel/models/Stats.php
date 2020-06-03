<?php

namespace app\modules\panel\models;

use yii\behaviors\TimestampBehavior;
use yii\helpers\ArrayHelper;

/**
 * Stats model
 *
 * @property integer $id
 * @property string $ua
 * @property string $ip
 * @property string $category
 * @property string $item ID целевой записи
 * @property integer $v Просмотр
 * @property integer $uv Уникальный просмотр
 * @property integer $c Клик
 * @property integer $uc Уникальные клик
 * @property float $ctr
 * @property integer $created_at
 *
 * @property integer $totalV
 * @property integer $totalUV
 * @property integer $totalC
 * @property integer $totalUC
 *
 * @property Model $recordItem
 * @property StatsUserAgent $uaItem
 * @property StatsIP $ipItem
 */
class Stats extends StatsActiveRecord
{
    /**
     * Имя категорий
     */
    const ITEM_CATEGORY_NEWS = 'news';
    const ITEM_CATEGORY_FULL_NEWS = 'full_news';
    const ITEM_CATEGORY_TEASER = 'teaser';

    /**
     * Действие
     */
    const ACTION_VIEW = 'view';
    const ACTION_CLICK = 'click';

    /**
     * @var integer
     * See StatsSearch
     */
    public $totalV, $totalUV, $totalC, $totalUC;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%stats}}';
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
                    'ua', 'ip'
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
                'ctr',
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
            'totalV' => 'Показы',
            'totalUV' => 'Уник. показы',
            'totalC' => 'Клики',
            'totalUC' => 'Уник. клики',
        ];
    }

    /**
     * {@inheritdoc}
     * @return StatsQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new StatsQuery(get_called_class());
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRecordItem()
    {
        return $this->hasOne(
            News::class, ['id' => 'item']
        );
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIpItem()
    {
        return $this->hasOne(
            StatsIP::class, ['id' => 'ip']
        );
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUaItem()
    {
        return $this->hasOne(
            StatsUserAgent::class, ['id' => 'ua']
        );
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }
}