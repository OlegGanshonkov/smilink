<?php

namespace app\modules\panel\models;

/**
 * This is the ActiveQuery class for [[Teaser]].
 *
 * @see TeaserCategory
 */
class TeaserQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return Teaser[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return Teaser|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

}
