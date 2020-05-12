<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%log}}`.
 */
class m200512_112658_create_log_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%log}}', [
            'id' => $this->primaryKey(),
            'level' => $this->integer(11)->defaultValue(NULL),
            'category' => $this->string(255)->defaultValue(NULL),
            'log_time' => $this->double()->defaultValue(NULL),
            'prefix' => $this->text()->defaultValue(NULL),
            'message' => $this->text()->defaultValue(NULL),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%log}}');
    }
}
