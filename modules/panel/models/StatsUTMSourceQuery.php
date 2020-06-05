<?php

namespace app\modules\panel\models;

/**
 * This is the ActiveQuery class for [[StatsUTMSource]].
 *
 * @see StatsUTMSource
 */
class StatsUTMSourceQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return StatsUTMSource[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return StatsUTMSource|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * {@inheritdoc}
     * @return StatsUTMSourceQuery|array|null
     */
    public function byName($name)
    {
        return parent::andWhere(compact('name'));
    }
}
