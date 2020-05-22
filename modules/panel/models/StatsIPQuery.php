<?php

namespace app\modules\panel\models;

/**
 * This is the ActiveQuery class for [[StatsIP]].
 *
 * @see StatsIP
 */
class StatsIPQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return StatsIP[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return StatsIP|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * {@inheritdoc}
     * @return StatsIPQuery|array|null
     */
    public function byIP($ip)
    {
        return parent::andWhere(compact(
            'ip'
        ));
    }
}
