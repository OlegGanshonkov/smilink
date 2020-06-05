<?php

namespace app\modules\panel\models;

use app\modules\common\queue\SetUpNewsCompanyJob;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use yii;

/**
 * NewsCompany model
 *
 * @property integer $id
 * @property integer $status
 * @property string $name
 * @property integer $created_at
 * @property integer $updated_at
 */
class NewsCompany extends ActiveRecord
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE   = 10;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%news_company}}';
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
                    'name', 'rss'
                ],
                'required',
            ],
            [
                'status',
                'default',
                'value' => self::STATUS_ACTIVE
            ],
            [
                'status',
                'in',
                'range' => [
                    self::STATUS_ACTIVE, self::STATUS_INACTIVE
                ]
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
            'name' => 'Наименование',
            'status' => 'Статус',
            'rss' => 'Имя rss ленты',
        ];
    }

    /**
     * {@inheritdoc}
     * @return NewsCompanyQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new NewsCompanyQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * @param bool $insert
     * @param array $changedAttributes
     */
    public function afterSave($insert, $changedAttributes)
    {
        if ($insert) {
            Yii::$app->newsQueue->push(new SetUpNewsCompanyJob([
                'company' => $this->primaryKey
            ]));
        }
        parent::afterSave($insert, $changedAttributes);
    }

    /**
     * @return array
     */
    public static function getFilter()
    {
        return ArrayHelper::map(NewsCompany::find()->asArray()->all(), 'id', 'name');
    }
}