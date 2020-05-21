<?php

namespace app\modules\panel\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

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
                    'ua'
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
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }
}