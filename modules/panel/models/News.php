<?php

namespace app\modules\panel\models;

use app\modules\panel\behaviors\SiteMap;
use app\modules\common\queue\CompanyRelationJob;
use app\traits\ContentTrait;
use app\traits\StatsTrait;
use Imagine\Image\ManipulatorInterface;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use Yii;
use yii\web\Application;
use yii\caching\TagDependency;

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
 * @property integer $company
 * @property integer $created_at
 * @property integer $updated_at
 * @property int $click клики
 * @property int $view просмотры
 * @property int $uniqueClick уникальные клики
 * @property int $uniqueView уникальные просмотры
 * @property float $ctr CTR
 *
 * @property NewsCategory $categories
 * @property NewsCompanyRelation $companyRelation
 */
class News extends ActiveRecord
{
    use StatsTrait, ContentTrait;

    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 10;

    const BLOCK_TYPE_TOP = 1;
    const BLOCK_TYPE_LEFT = 2;
    const BLOCK_TYPE_RIGHT = 3;
    const BLOCK_TYPE_BOTTOM = 4;
    const BLOCK_TYPE_LAST = 5;
    const BLOCK_TYPES = [
        self::BLOCK_TYPE_TOP => 'blockTypeTop',
        self::BLOCK_TYPE_BOTTOM => 'blockTypeBottom',
        self::BLOCK_TYPE_LEFT => 'blockTypeLeft',
        self::BLOCK_TYPE_RIGHT => 'blockTypeRight',
    ];

    const TAG_NEWS_SEARCH_FRONT = 'newsSearchFront';

    const HIDE_EXT = ['smi2' => 'smi2', 'mirtesen' => 'mirtesen', 'main' => 'main'];

    /**
     * @var string виртуальное поле id компаний
     */
    protected $listCompany;

    /**
     * @var bool
     */
    public $hasExtCode = false;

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
                'sitemap' => [
                    'class' => SiteMap::class,
                    'group' => 'news' // Обязательно! Необходим для URL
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
                        // для фронта:
                        'thumb_small' => [
                            'width' => 110,
                            'quality' => 70,
                            'mode' => ManipulatorInterface::THUMBNAIL_OUTBOUND,
                        ],
                        'thumb' => [
                            'width' => 400,
                            'height' => 200,
                            'quality' => 100,
                            'mode' => ManipulatorInterface::THUMBNAIL_OUTBOUND,
                        ],
                        'thumb_big' => [
                            'height' => 430,
                            'quality' => 70,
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
                    'content', 'anons', 'listCompany', 'source_url'
                ],
                'safe'
            ],
            [['click', 'view', 'uniqueClick', 'uniqueView'], 'integer'],
            [['ctr'], 'safe'],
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
            $basePath, '/uploads/news/images/', implode(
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
            $basePath, '/uploads/news/images/', implode(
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
            'url' => 'URL новости',
            'source_url' => 'URL источника',
            'listCompany' => 'Компании',
            'click' => 'Клики',
            'view' => 'Просмотры',
            'uniqueClick' => 'Уникальные клики',
            'uniqueView' => 'Уникальные просмотры',
            'ctr' => 'CTR',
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
     * @param $companyId
     * @return \yii\db\ActiveQuery
     */
    public function getCompany($companyId)
    {
        return $this->hasOne(NewsCompany::class, ['id' => 'company'])
            ->via('companyRelation')->andWhere([NewsCompany::tableName() . '.id' => $companyId]);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAllCompanies()
    {
        return $this->hasMany(NewsCompany::class, ['id' => 'company'])
            ->via('companyRelation');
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
     * @return \yii\db\ActiveQuery
     */
    public function getCompanyRelation()
    {
        return $this->hasMany(
            NewsCompanyRelation::class, ['news' => 'id']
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
            'smallImage' => function ($model) {
                return $model->getThumbUploadUrl('image', 'thumb_small');
            },
            'middleImage' => function ($model) {
                return $model->getThumbUploadUrl('image', 'thumb');
            },
            'fullImage' => function ($model) {
                return $model->getThumbUploadUrl('image', 'thumb_big');
            },
            'content' => function ($model) {
                $searchValue = Yii::$app->request->get('search');
                if ($searchValue) {
                    $pos = mb_strpos($model->content, $searchValue);
                    $newTopVal = ($pos - 100) < 0 ? 0 : $pos - 100;
                    $topContent = mb_substr($model->content, $newTopVal, $pos);
                    $bottomContent = mb_substr($model->content, $pos, 100);
                    $newContent = '..' . $topContent . $bottomContent . '..';
                    $newContent = str_replace('[teaser]', '', $newContent);
                    $newContent = str_replace($searchValue, '<span class="searchTag">' . $searchValue . '</span>',
                        $newContent);
                    return $newContent;
                }
                return $model->content;
            },
            'source' => function ($model) {
                return $model->source_url;
            },
            'category' => function ($model) {
                /** @var News */
                return $model->categories->name;
            },
            'date' => function ($model) {
                /** @var News */
                return Yii::$app->formatter->asDatetime($model->created_at, 'php:d M Y H:i');
            },
            'hasExtCode' => function ($model) {
                /** @var News */
                return $model->hasExtCode;
            }
        ];
    }

    /**
     * @return array
     */
    public function getListCompany()
    {
        if (isset($this->companyRelation)) {
            return ArrayHelper::map(
                $this->companyRelation, 'id', 'company'
            );
        }
    }

    /**
     * @param bool $insert
     * @param array $changedAttributes
     */
    public function afterSave($insert, $changedAttributes)
    {
        if (!empty($this->listCompany)) {
            Yii::$app->newsQueue->push(new CompanyRelationJob([
                'news' => $this,
                'listCompany' => $this->listCompany,
            ]));
        }
        parent::afterSave($insert, $changedAttributes);

        TagDependency::invalidate(Yii::$app->cache, News::TAG_NEWS_SEARCH_FRONT);
    }

    public function afterDelete()
    {
        parent::afterDelete(); // TODO: Change the autogenerated stub

        TagDependency::invalidate(Yii::$app->cache, News::TAG_NEWS_SEARCH_FRONT);
    }

    /**
     * @inheritdoc
     */
    public function afterFind()
    {
        parent::afterFind(); // TODO: Change the autogenerated stub
    }
}