<?php

namespace app\modules\panel\models;

use yii\db\ActiveRecord;

/**
 * NewsCompanyRelation model
 *
 * @property integer $id
 * @property integer $news
 *
 * @property NewsCompany $companies
 * @property News $newsItem
 */
class NewsCompanyRelation extends ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%news_company_relation}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'news', 'company'
                ],
                'required',
            ],
            [
                'company',
                'exist',
                'targetClass' => NewsCompany::class,
                'targetAttribute' => 'id',
            ],
            [
                'news',
                'exist',
                'targetClass' => News::class,
                'targetAttribute' => 'id',
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'news' => 'ID новости',
        ];
    }

    /**
     * {@inheritdoc}
     * @return NewsCompanyRelationQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new NewsCompanyRelationQuery(get_called_class());
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCompanies()
    {
        return $this->hasOne(
            NewsCompany::class, ['id' => 'company']
        );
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