<?php

use yii\db\Migration;
use \app\modules\panel\models\NewsCategory;

/**
 * Class m200515_065551_alter_news_category_table
 */
class m200515_065551_alter_news_category_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            NewsCategory::tableName(),
            'url',
            $this->string(120)->unique()->notNull()->comment('URL категории')->after('content')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(
            NewsCategory::tableName(),
            'url'
        );
    }
}
