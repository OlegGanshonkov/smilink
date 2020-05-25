<?php

use yii\db\Migration;

/**
 * Class m200525_075228_create_index_stats_ua
 */
class m200525_075228_create_index_stats_ua extends Migration
{
    /**
     * @var string
     */
    const TABLE_NAME = '{{%stats_user_agent}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createIndex('MD5-ua',self::TABLE_NAME, ['md5']);
        $this->createIndex('UA-ua',self::TABLE_NAME, ['ua']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('MD5-ua',self::TABLE_NAME);
        $this->dropIndex('UA-ua',self::TABLE_NAME);
    }
}
