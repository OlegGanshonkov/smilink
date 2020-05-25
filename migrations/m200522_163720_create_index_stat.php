<?php

use yii\db\Migration;

/**
 * Class m200522_163720_create_index_stat
 */
class m200522_163720_create_index_stat extends Migration
{
    /**
     * @var string
     */
    const TABLE_NAME = '{{%stats}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createIndex('STAT_NEWS',self::TABLE_NAME, ['news']);
        $this->createIndex('STAT_IP',self::TABLE_NAME, ['ip']);
        $this->createIndex('STAT_UA',self::TABLE_NAME, ['ua']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('STAT_NEWS',self::TABLE_NAME);
        $this->dropIndex('STAT_IP',self::TABLE_NAME);
        $this->dropIndex('STAT_UA',self::TABLE_NAME);
    }
}
