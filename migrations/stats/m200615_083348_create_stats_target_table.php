<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%stats_target}}`.
 */
class m200615_083348_create_stats_target_table extends Migration
{
    /**
     * @var string
     */
    const TABLE_NAME = '{{%stats_target}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::TABLE_NAME, [
            'id' => $this->primaryKey(11)->unsigned()->comment('ID'),
            'name' => $this->string(255)->notNull()->comment('Наименование'),
        ]);
        $this->createIndex('NAME-target',self::TABLE_NAME, ['name'], true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('NAME-target',self::TABLE_NAME);
        $this->dropTable(self::TABLE_NAME);
    }
}
