<?php

namespace app\modules\panel\models;

/**
 * This is the ActiveQuery class for [[StatsTarget]].
 *
 * @see StatsTarget
 */
class StatsTargetQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return StatsTarget[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return StatsTarget|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * {@inheritdoc}
     * @return StatsTargetQuery|array|null
     */
    public function byName($name)
    {
        return parent::andWhere(compact('name'));
    }
}
