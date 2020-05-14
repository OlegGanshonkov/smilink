<?php

namespace app\modules\panel\models;

/**
 * This is the ActiveQuery class for [[TeaserCategory]].
 *
 * @see TeaserCategory
 */
class TeaserCategoryQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return TeaserCategory[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TeaserCategory|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

}
