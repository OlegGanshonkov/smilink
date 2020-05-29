<?php

use yii\db\Migration;

/**
 * Class m200528_092026_create_table_ips_table_on_db2
 */
class m200528_092026_create_table_stats_ips_table_on_db2 extends Migration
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
        $this->createTable(self::TABLE_NAME, [
            'id' => $this->primaryKey(11)->unsigned()->comment('ID'),
            'ip' => $this->integer(10)->unsigned()->comment('IP Адрес'),
        ]);
        $this->createIndex('IP-ips',self::TABLE_NAME, ['ip'], true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('IP-ips',self::TABLE_NAME);
        $this->dropTable(self::TABLE_NAME);
    }
}
