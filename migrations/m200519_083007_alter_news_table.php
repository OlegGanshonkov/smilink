<?php

use yii\db\Migration;
use app\modules\panel\models\News;

/**
 * Class m200519_083007_alter_news_table
 */
class m200519_083007_alter_news_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            News::tableName(),
            'source_url',
            $this->string(120)->comment('URL источника')->after('url')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(
            News::tableName(),
            'source_url'
        );
    }
}
