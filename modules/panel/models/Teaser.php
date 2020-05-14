<?php

namespace app\modules\panel\models;

use Yii;

/**
 * This is the model class for table "teaser".
 *
 * @property int $id ID
 * @property string $name Наименование
 * @property int $status Статус
 * @property int $category Категория
 * @property int $company Компания
 * @property string|null $image Изображение
 * @property int|null $created_at Дата создания (unix)
 * @property int|null $updated_at Дата обновления (unix)
 *
 */
class Teaser extends \yii\db\ActiveRecord
{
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
            [['name', 'status', 'category', 'company'], 'required'],
            [['status', 'category', 'company', 'created_at', 'updated_at'], 'integer'],
            [['name'], 'string', 'max' => 120],
            [['image'], 'string', 'max' => 255],
            [['company'], 'exist', 'skipOnError' => true, 'targetClass' => Company::class, 'targetAttribute' => ['company' => 'id']],
            [['category'], 'exist', 'skipOnError' => true, 'targetClass' => TeaserCategory::class, 'targetAttribute' => ['category' => 'id']],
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
            'image' => 'Фото',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

}
