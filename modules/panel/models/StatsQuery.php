<?php

namespace app\modules\panel\models;

/**
 * This is the ActiveQuery class for [[Stats]].
 *
 * @see Stats
 */
class StatsQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return Stats[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return Stats|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * {@inheritdoc}
     * @return StatsQuery|array|null
     */
    public function byNews($news)
    {
        return parent::andWhere(compact(
            'news'
        ));
    }

    /**
     * {@inheritdoc}
     * @return StatsQuery|array|null
     */
    public function byIp($news)
    {
        return parent::andWhere(compact(
            'news'
        ));
    }
}
