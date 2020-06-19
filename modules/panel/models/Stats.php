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
 * @property integer $us UTM Source (Источник)
 * @property integer $t Target (Метка/Цель)
 * @property integer $p Partner (Партнер)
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
 * @property StatsUTMSource $usItem
 * @property StatsTarget $tItem
 * @property StatsPartner $pItem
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
     * scenarios
     */
    const SCENARIO_HISTORY = 'history';

    /**
     * @var integer
     */
    public $updated_at;

    /**
     * @var integer
     * See StatsSearch
     */
    public $totalV, $totalUV, $totalC, $totalUC, $date;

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
                'required',
                'on' => self::SCENARIO_DEFAULT,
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
                'history',
                'default',
                'value' => true,
                'on' => self::SCENARIO_HISTORY,
            ],
            [
                ['ctr', 'us', 't', 'p'],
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
            'item' => 'ID записи',
            'category' => 'Категория',
            'totalV' => 'Показы',
            'totalUV' => 'Уник. показы',
            'totalC' => 'Клики',
            'totalUC' => 'Уник. клики',
            'us'  => 'UTM источник',
            't'  => 'Метка',
            'p'   => 'Партнёр',
            'date'   => 'Дата'
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        $scenarios = parent::scenarios();

        $scenarios[self::SCENARIO_HISTORY] = [
            'history', 'c', 'uc', 'v', 'uv', 'category', 'us', 't', 'ctr', 'p'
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
        ];
        return $category[$name];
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
     * @return \yii\db\ActiveQuery
     */
    public function getUsItem()
    {
        return $this->hasOne(
            StatsUTMSource::class, ['id' => 'us']
        );
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTItem()
    {
        return $this->hasOne(
            StatsTarget::class, ['id' => 'p']
        );
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPItem()
    {
        return $this->hasOne(
            StatsPartner::class, ['id' => 'p']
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