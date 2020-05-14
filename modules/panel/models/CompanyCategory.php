<?php

namespace app\modules\panel\models;

use Yii;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "company_category".
 *
 * @property int $id ID
 * @property string $name Наименование
 * @property int $created_at Дата создания (unix)
 * @property int $updated_at Дата обновления (unix)
 *
 * @property Company[] $companies
 */
class CompanyCategory extends ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%company_category}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', ], 'required'],
            [['created_at', 'updated_at'], 'integer'],
            [['name'], 'string', 'max' => 120],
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

}
