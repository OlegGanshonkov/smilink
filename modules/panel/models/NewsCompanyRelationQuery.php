<?php

namespace app\modules\panel\models;
use yii\db\Query;

/**
 * This is the ActiveQuery class for [[NewsCompanyRelation]].
 *
 * @see NewsCompanyRelation
 */
class NewsCompanyRelationQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return NewsCompanyRelation[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return NewsCompanyRelation|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * {@inheritdoc}
     * @return NewsCompanyRelationQuery|array|null
     */
    public function byRssCompany($rss)
    {
        return parent::joinWith([
            'companies' => function(Query $query) use ($rss) {
                return $query->andWhere(
                    compact('rss')
                );
            }
        ]);
    }
}
