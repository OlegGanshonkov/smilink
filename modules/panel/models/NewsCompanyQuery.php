<?php

namespace app\modules\panel\models;

/**
 * This is the ActiveQuery class for [[NewsCompany]].
 *
 * @see NewsCompany
 */
class NewsCompanyQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return News[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return News|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
