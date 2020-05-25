<?php

use yii\db\Migration;

/**
 * Class m200525_075223_create_index_stats_ips
 */
class m200525_075223_create_index_stats_ips extends Migration
{
    /**
     * @var string
     */
    const TABLE_NAME = '{{%stats_ips}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createIndex('IP-ips',self::TABLE_NAME, ['ip']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('IP-ips',self::TABLE_NAME);
    }
}
