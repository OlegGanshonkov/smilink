<?php

use yii\db\Migration;

/**
 * Class m200528_092822_create_table_user_agent_table_on_db2
 */
class m200528_092822_create_table_stats_user_agent_table_on_db2 extends Migration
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
        $this->createTable(self::TABLE_NAME, [
            'id' => $this->primaryKey(11)->unsigned()->comment('ID'),
            'ua' => $this->string(255)->notNull()->comment('UserAgent'),
            'md5' => $this->string(100)->notNull()->comment('MD5 UserAgent'),
        ]);
        $this->createIndex('MD5-ua',self::TABLE_NAME, ['md5'], true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('MD5-ua',self::TABLE_NAME);
        $this->dropTable(self::TABLE_NAME);
    }
}
