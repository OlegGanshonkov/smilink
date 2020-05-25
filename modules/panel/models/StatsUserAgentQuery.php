<?php

namespace app\modules\panel\models;

/**
 * This is the ActiveQuery class for [[StatsUserAgent]].
 *
 * @see StatsUserAgent
 */
class StatsUserAgentQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return StatsUserAgent[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return StatsUserAgent|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * {@inheritdoc}
     * @return StatsUserAgentQuery|array|null
     */
    public function byMd5($md5)
    {
        return parent::andWhere(compact('md5'));
    }
}
