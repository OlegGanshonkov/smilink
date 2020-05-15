<?php

use yii\db\Migration;
use \app\modules\panel\models\News;

/**
 * Class m200515_065604_alter_news_table
 */
class m200515_065604_alter_news_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            News::tableName(),
            'url',
            $this->string(120)->unique()->notNull()->comment('URL новости')->after('category')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(
            News::tableName(),
            'url'
        );
    }
}
