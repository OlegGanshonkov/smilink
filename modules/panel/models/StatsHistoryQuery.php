<?php

namespace app\modules\panel\models;

/**
 * This is the ActiveQuery class for [[StatsHistory]].
 *
 * @see StatsHistory
 */
class StatsHistoryQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return StatsHistory[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return StatsHistory|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * {@inheritdoc}
     * @return StatsHistoryQuery|array|null
     */
    public function byItem($item)
    {
        return parent::andWhere(compact(
            'item'
        ));
    }
}
