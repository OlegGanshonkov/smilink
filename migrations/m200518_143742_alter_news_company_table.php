<?php

use yii\db\Migration;
use \app\modules\panel\models\NewsCompany;

/**
 * Class m200518_143742_alter_news_company_table
 */
class m200518_143742_alter_news_company_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            NewsCompany::tableName(),
            'rss',
            $this->string(120)->unique()->notNull()->comment('Имя RSS ленты')->after('status')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(
            NewsCompany::tableName(),
            'rss'
        );
    }
}
