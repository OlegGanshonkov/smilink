<?php

namespace app\modules\panel\models;

use app\modules\common\queue\CompanyRelationJob;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\caching\TagDependency;

/**
 * This is the model class for table "teaser".
 *
 * @property int $id ID
 * @property string $name Наименование
 * @property int $status Статус
 * @property int $category Категория
 * @property int $company Компания
 * @property string|null $image Изображение
 * @property string|null $url Целевая ссылка
 * @property int|null $created_at Дата создания (unix)
 * @property int|null $updated_at Дата обновления (unix)
 *
 * @property TeaserCategory $teaserCategory Категория
 */
class Teaser extends \yii\db\ActiveRecord
{
    const STATUS_OFF = 1;
    const STATUS_ON = 2;
    const STATUS_TEST = 3;
    const STATUS_QUEUE_TEST = 4;
    const STATUS_ARCHIVE = 5;
    const STATUSES = [
        self::STATUS_OFF => 'Остановлен',
        self::STATUS_ON => 'В работе',
        self::STATUS_TEST => 'Тестируется',
        self::STATUS_QUEUE_TEST => 'В очереди на тест',
        self::STATUS_ARCHIVE => 'Архив'
    ];

    const BLOCK_TYPE_LEFT = 1;
    const BLOCK_TYPE_CENTER = 2;
    const BLOCK_TYPE_IN_TEXT = 3;
    const BLOCK_TYPES = [
        self::BLOCK_TYPE_LEFT => 'blockTypeLeft',
        self::BLOCK_TYPE_CENTER => 'blockTypeCenter',
        self::BLOCK_TYPE_IN_TEXT => 'blockTypeInText',
    ];

    const TAG_TEASER_SEARCH_FRONT = 'teaserSearchFront';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%teaser}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'category', 'company'], 'required'],
            [['status', 'category', 'company', 'created_at', 'updated_at'], 'integer'],
            [['name'], 'string', 'max' => 120],
            [['image', 'url'], 'string', 'max' => 255],
            [['status'], 'default', 'value' => self::STATUS_OFF],
            [['company'], 'exist', 'skipOnError' => true, 'targetClass' => Company::class, 'targetAttribute' => ['company' => 'id']],
            [['category'], 'exist', 'skipOnError' => true, 'targetClass' => TeaserCategory::class, 'targetAttribute' => ['category' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Заголовок',
            'status' => 'Статус',
            'category' => 'Категория',
            'company' => 'Компания',
            'image' => 'Картинка',
            'url' => 'Целевая ссылка',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTeaserCategory()
    {
        return $this->hasOne(TeaserCategory::class, ['id' => 'category']);
    }

    /**
     * @param bool $insert
     * @param array $changedAttributes
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if(!$insert) {
            TagDependency::invalidate(Yii::$app->cache, Teaser::TAG_TEASER_SEARCH_FRONT);
        }
    }

}
