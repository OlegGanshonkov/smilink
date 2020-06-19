<?php

namespace app\modules\panel\models;

/**
 * This is the ActiveQuery class for [[StatsPartner]].
 *
 * @see StatsPartner
 */
class StatsPartnerQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return StatsPartner[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return StatsPartner|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * {@inheritdoc}
     * @return StatsPartnerQuery|array|null
     */
    public function byName($name)
    {
        return parent::andWhere(compact('name'));
    }
}
