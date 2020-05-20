<?php

namespace app\modules\panel\models;

/**
 * This is the ActiveQuery class for [[NewsCompanyRelation]].
 *
 * @see NewsCompanyRelation
 */
class NewsCompanyRelationQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return NewsCompanyRelation[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return NewsCompanyRelation|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
