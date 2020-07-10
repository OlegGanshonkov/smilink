<?php

use yii\db\Migration;

/**
 * Class m200709_124033_change_stats
 */
class m200709_124033_change_stats extends Migration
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
        $this->createIndex('STATS_item_ip_userAgent_utmSource_target', self::TABLE_NAME,
            ['item', 'ip', 'userAgent', 'utmSource', 'target']);
        $this->createIndex('STATS_dateYmd_history_view', self::TABLE_NAME,
            ['dateYmd', 'history', 'view']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200709_124033_change_stats cannot be reverted.\n";

        return false;
    }

}
