<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%stats_user_agent}}`.
 */
class m200521_072829_create_stats_user_agent_table extends Migration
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
            'ua' => $this->string(100)->notNull()->comment('User Agent'),
            'md5' => $this->string(100)->unique()->notNull()->comment('MD5 User Agent'),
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
