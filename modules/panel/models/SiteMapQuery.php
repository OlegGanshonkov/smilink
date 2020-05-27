<?php

namespace app\modules\panel\models;

/**
 * This is the ActiveQuery class for [[SiteMap]].
 *
 * @see SiteMap
 */
class SiteMapQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return SiteMap[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return SiteMap|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * {@inheritdoc}
     * @return SiteMap|array|null
     */
    public function oneItem($class, $item)
    {
        return parent::where(compact('class', 'item'))
            ->one();
    }
}
