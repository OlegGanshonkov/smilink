<?php

namespace app\modules\panel\models;

use Imagine\Image\ManipulatorInterface;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

/**
 * News model
 *
 * @property integer $id
 * @property integer $status
 * @property string $name
 * @property string $teaser
 * @property string $image
 * @property string $content
 * @property string $source_url
 * @property integer $category
 * @property string $url
 * @property integer $created_at
 * @property integer $updated_at
 *
 * @property NewsCategory $categories
 */
class News extends ActiveRecord
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE   = 10;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%news}}';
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
                ],
                'image_upload' => [
                    'class' => \mohorev\file\UploadImageBehavior::class,
                    'attribute' => 'image',
                    'path' => [self::class, 'buildImagePath'],
                    'url' => [self::class, 'buildImageUrl'],
                    'scenarios' => [
                        self::SCENARIO_DEFAULT,
                    ],
                    'placeholder' => '@webroot/images/no-photo.png',
                    'thumbs' => [
                        'default' => [
                            'width' => 1920,
                            'quality' => 100,
                        ],
                        'small_preview' => [
                            'width' => 60,
                            'height' => 60,
                            'quality' => 100,
                            'mode' => ManipulatorInterface::THUMBNAIL_OUTBOUND,
                        ],
                        'thumb' => [
                            'height' => 100,
                            'quality' => 100,
                            'mode' => ManipulatorInterface::THUMBNAIL_OUTBOUND,
                        ],
                    ],
                ],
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
                    'name',
                    'category',
                    'url'
                ],
                'required',
            ],
            [
                'category',
                'exist',
                'targetClass' => NewsCategory::class,
                'targetAttribute' => 'id',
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
            ],
            [
                'image',
                'default',
                'value' => null,
            ],
            [
                'image',
                'image',
                'extensions' => ['png', 'jpg', 'gif', 'jpeg'],
            ],
            [
                'url',
                'unique'
            ],
            [
                [
                    'content', 'anons', 'company', 'source_url'
                ],
                'safe'
            ]
        ];
    }

    /**
     * @param News|\yii\db\ActiveRecord $news
     * @param string $basePath
     *
     * @return string
     */
    public static function buildImagePath(News $news, $basePath = '@webroot')
    {
        return implode('', [
            $basePath, '/upload/news/images/', implode(
                '/', array_slice(str_split(md5($news->id), 2), 0, 2)
            )
        ]);
    }

    /**
     * @param News|\yii\db\ActiveRecord $news
     * @param string $basePath
     *
     * @return string
     */
    public static function buildImageUrl(News $news, $basePath = '@web')
    {
        return implode('', [
            $basePath, '/upload/news/images/', implode(
                '/', array_slice(str_split(md5($news->id), 2), 0, 2)
            )
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Наименование',
            'image' => 'Изображение',
            'status' => 'Статус',
            'anons' => 'Описание',
            'content' => 'Содержимое',
            'category' => 'Категория',
            'company' => 'Компания',
            'url' => 'URL новости',
            'source_url' => 'URL источника',
        ];
    }

    /**
     * {@inheritdoc}
     * @return NewsQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new NewsQuery(get_called_class());
    }

    /**
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCategories()
    {
        return $this->hasOne(
            NewsCategory::class, ['id' => 'category']
        );
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCompanies()
    {
        return $this->hasMany(
            NewsCompany::class, ['id' => 'company']
        );
    }

    /**
     * @return array
     */
    public function fields()
    {
        return [
            'id' => function ($model) {
                return $model->id;
            },
            'name' => function ($model) {
                return $model->name;
            },
            'image' => function ($model) {
                return $model->getThumbUploadUrl('image', 'small_preview');
            },
            'content' => function ($model) {
                return $model->content;
            },
            'source' => function ($model) {
                return $model->source_url;
            },
        ];
    }
}