<?php

namespace app\modules\panel\models;

use yii\behaviors\TimestampBehavior;
use yii\helpers\ArrayHelper;

/**
 * Stats model
 *
 * @property integer $id
 * @property string $userAgent
 * @property string $ip
 * @property string $category
 * @property string $item ID целевой записи
 * @property integer $view Просмотр
 * @property integer $uniqueView Уникальный просмотр
 * @property integer $click Клик
 * @property integer $uniqueClick Уникальные клик
 * @property float $ctr
 * @property float $date
 * @property integer $utmSource UTM Source (Источник)
 * @property integer $target Target (Метка/Цель)
 * @property integer $partner Partner (Партнер)
 * @property integer $created_at
 * @property integer $dateYmd
 *
 * @property Model $recordItem
 * @property StatsUserAgent $userAgentItem
 * @property StatsIP $ipItem
 * @property StatsUTMSource $utmSourceItem
 * @property StatsTarget $targetItem
 * @property StatsPartner $partnerItem
 */
class Stats extends StatsActiveRecord
{
    /**
     * Имя категорий
     */
    const ITEM_CATEGORY_NEWS = 'news';
    const ITEM_CATEGORY_FULL_NEWS = 'full_news';
    const ITEM_CATEGORY_TEASER = 'teaser';
    const ITEM_CATEGORY_NEWS_CLICK_OUT = 'news_out';
    const ITEM_CATEGORY_FULL_NEWS_CLICK_OUT = 'full_news_out';

    /**
     * Действие
     */
    const ACTION_VIEW = 'view';
    const ACTION_CLICK = 'click';

    /**
     * scenarios
     */
    const SCENARIO_HISTORY = 'history';

    /**
     * @var integer
     * See StatsSearch
     */
    public $date;

    /**
     * @var integer
     * See StatsSearch
     */
    public $ctr;

    /**
     * @var string объединение меток по партнёрам
     */
    public $groupCategory;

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
                    'updatedAtAttribute' => false,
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
                    'userAgent', 'ip'
                ],
                'required',
                'on' => self::SCENARIO_DEFAULT,
            ],
            [
                [
                    'click', 'uniqueClick', 'view', 'uniqueView'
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
                    self::ITEM_CATEGORY_NEWS_CLICK_OUT,
                    self::ITEM_CATEGORY_FULL_NEWS_CLICK_OUT,
                ],
            ],
            [
                'utmSource',
                'exist',
                'targetClass' => StatsUTMSource::class,
                'targetAttribute' => 'id',
            ],
            [
                'target',
                'exist',
                'targetClass' => StatsTarget::class,
                'targetAttribute' => 'id',
            ],
            [
                'history',
                'default',
                'value' => true,
                'on' => self::SCENARIO_HISTORY,
            ],
            [
                ['ctr', 'utmSource', 'target', 'partner'],
                'safe'
            ],
            [
                'created_at', 'safe', 'on' => self::SCENARIO_HISTORY
            ],
            [['dateYmd'], 'integer']
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'item' => 'ID записи',
            'category' => 'Категория',
            'view' => 'Показы',
            'uniqueView' => 'Уник. показы',
            'click' => 'Клики',
            'uniqueClick' => 'Уник. клики',
            'utmSource' => 'UTM источник',
            'target' => 'Метка',
            'partner' => 'Партнёр',
            'date' => 'Дата',
            'ctr' => 'CTR'
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        $scenarios = parent::scenarios();

        $scenarios[self::SCENARIO_HISTORY] = [
            'history', 'click', 'uniqueClick', 'view', 'uniqueView', 'category', 'utmSource', 'target', 'ctr', 'partner',
            'dateYmd', 'ip', 'userAgent'
        ];

        return $scenarios;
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
     * Возвращает mapping: category code => label.
     *
     * @param bool $name
     *
     * @return array|mixed
     */
    public static function getCategoryName($name = false)
    {
        $category = [
            self::ITEM_CATEGORY_FULL_NEWS => 'Новости (FULL NEWS)',
            self::ITEM_CATEGORY_NEWS => 'Новости (NEWS)',
            self::ITEM_CATEGORY_TEASER => 'Тизеры',
            self::ITEM_CATEGORY_NEWS_CLICK_OUT => 'Клик по внешним блокам с (NEWS)',
            self::ITEM_CATEGORY_FULL_NEWS_CLICK_OUT => 'Клик по внешним блокам с (FULL NEWS)',
        ];
        if ($name) {
            return $category[$name];
        } else {
            return $category;
        }
    }

    /**
     * @param bool $name
     *
     * Возвращает мэппинг CSS-классов для категорий.
     *
     * @return array
     */
    public static function getCategoryCssStyle($name = false)
    {
        $category = [
            self::ITEM_CATEGORY_FULL_NEWS => 'info',
            self::ITEM_CATEGORY_NEWS => 'success',
            self::ITEM_CATEGORY_TEASER => 'danger',
            self::ITEM_CATEGORY_FULL_NEWS_CLICK_OUT => 'info',
            self::ITEM_CATEGORY_NEWS_CLICK_OUT => 'success',
        ];
        return $category[$name];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRecordItem()
    {
        if ($this->category == self::ITEM_CATEGORY_NEWS ||
            $this->category == self::ITEM_CATEGORY_FULL_NEWS
        ) {
            return $this->hasOne(
                News::class, ['id' => 'item']
            );
        } else if ($this->category == self::ITEM_CATEGORY_TEASER) {
            return $this->hasOne(
                Teaser::class, ['id' => 'item']
            );
        }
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
    public function getUserAgentItem()
    {
        return $this->hasOne(
            StatsUserAgent::class, ['id' => 'userAgent']
        );
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUtmSourceItem()
    {
        return $this->hasOne(
            StatsUTMSource::class, ['id' => 'utmSource']
        );
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTargetItem()
    {
        return $this->hasOne(
            StatsTarget::class, ['id' => 'target']
        );
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPartnerItem()
    {
        return $this->hasOne(
            StatsPartner::class, ['id' => 'partner']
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