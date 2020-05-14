<?php

namespace app\modules\panel\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "company".
 *
 * @property int $id ID
 * @property string $name Наименование
 * @property int $status Статус
 * @property int $category Категория
 * @property int $created_at Дата создания (unix)
 * @property int $updated_at Дата обновления (unix)
 *
 * @property CompanyCategory $companyCategory
 */
class Company extends ActiveRecord
{
    const STATUS_OFF = 1;
    const STATUS_ON = 2;
    const STATUS_ARCHIVE = 3;
    const STATUSES = [
        self::STATUS_OFF => 'Остановлен',
        self::STATUS_ON => 'В работе',
        self::STATUS_ARCHIVE => 'Архив'
    ];

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%company}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'status', 'category', ], 'required'],
            [['status', 'category', 'created_at', 'updated_at'], 'integer'],
            [['name'], 'string', 'max' => 120],
            [['category'], 'exist', 'skipOnError' => true, 'targetClass' => CompanyCategory::class, 'targetAttribute' => ['category' => 'id']],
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
            'name' => 'Название',
            'status' => 'Статус',
            'category' => 'Категория',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return array
     */
    public static function getList()
    {
        $query = self::find()->select('id, name');
        return ArrayHelper::map($query->asArray()->all(), 'id', 'name');
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCompanyCategory()
    {
        return $this->hasOne(CompanyCategory::class, ['id' => 'category']);
    }
}
