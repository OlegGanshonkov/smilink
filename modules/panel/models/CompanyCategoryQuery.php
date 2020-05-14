<?php

namespace app\modules\panel\models;

/**
 * This is the ActiveQuery class for [[CompanyCategory]].
 *
 * @see NewsCategory
 */
class CompanyCategoryQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return NewsCategory[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return NewsCategory|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

}
