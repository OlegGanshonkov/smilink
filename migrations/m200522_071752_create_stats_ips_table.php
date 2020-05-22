<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%stats_ips}}`.
 */
class m200522_071752_create_stats_ips_table extends Migration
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
            'ip' => $this->string(20)->unique()->comment('IP Адрес'),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable(self::TABLE_NAME);
    }
}
