<?php

namespace app\modules\panel\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use yii\db\Query;

/**
 * Stats model
 *
 * @property integer $id
 * @property string $ua
 * @property string $md5
 * @property integer $views
 * @property integer $u_views
 * @property integer $clicks
 * @property integer $u_clicks
 * @property float $ctr
 * @property integer $created_at
 * @property integer $updated_at
 *
 * @property integer $totalViews
 * @property integer $totalUViews
 * @property integer $totalClicks
 * @property integer $totalUClicks
 *
 * @property News $newsItem
 * @property StatsUserAgent $uaItem
 * @property StatsIP $ipItem
 */
class Stats extends ActiveRecord
{
    /**
     * @var integer
     * See StatsSearch
     */
    public $totalViews, $totalUViews, $totalClicks, $totalUClicks;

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
                    'clicks', 'u_clicks', 'views', 'u_views'
                ],
                'default',
                'value' => false
            ],
            [
                'news',
                'exist',
                'targetClass' => News::class,
                'targetAttribute' => 'id',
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
            'totalViews' => 'Показы',
            'totalUViews' => 'Уник. показы',
            'totalClicks' => 'Клики',
            'totalUClicks' => 'Уник. клики',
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
    public function getNewsItem()
    {
        return $this->hasOne(
            News::class, ['id' => 'news']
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

    /**
     * @param bool $u_views
     */
    public function createUniqueView($u_views = true)
    {
        $query =
            (new self())::find()
                ->groupBy('ua, news, ip')
                ->orderBy(
                    'u_views ASC'
                );
        if ($stat = $query->one()) {
            $stat->updateAttributes(compact(
                'u_views'
            ));
        }

    }
}