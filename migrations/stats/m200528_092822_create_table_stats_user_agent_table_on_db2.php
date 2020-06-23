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
            'userAgent' => $this->text()->notNull()->comment('UserAgent'),
            'md5' => $this->string(100)->notNull()->comment('MD5 UserAgent'),
        ]);
        $this->createIndex('MD5-userAgent',self::TABLE_NAME, ['md5'], true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable(self::TABLE_NAME);
    }
}
