<?php

namespace app\modules\panel\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "teaser_category".
 *
 * @property int $id ID
 * @property string $name Наименование
 * @property int|null $created_at Дата создания (unix)
 * @property int|null $updated_at Дата обновления (unix)
 *
 * @property Teaser[] $teasers
 */
class TeaserCategory extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%teaser_category}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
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

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTeaserCategory()
    {
        return $this->hasOne(TeaserCategory::class, ['id' => 'category']);
    }
}
