<?php

use yii\db\Migration;
use \app\modules\panel\models\News;

/**
 * Class m200518_145949_alter_news_table
 */
class m200518_145949_alter_news_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            News::tableName(),
            'company',
            $this->integer(11)->unsigned()->comment('ID компании')->after('category')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(
            News::tableName(),
            'company'
        );
    }
}
