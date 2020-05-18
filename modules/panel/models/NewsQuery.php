<?php

namespace app\modules\panel\models;

use yii\db\Query;

/**
 * This is the ActiveQuery class for [[News]].
 *
 * @see News
 */
class NewsQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return News[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return News|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * {@inheritdoc}
     * @return News|array|null
     */
    public function byUrl($url)
    {
        return parent::where(
            compact('url')
        );
    }

    /**
     * {@inheritdoc}
     * @return News|array|null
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
