<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%stats_utm_source}}`.
 */
class m200605_130826_create_stats_utm_source_table extends Migration
{
    /**
     * @var string
     */
    const TABLE_NAME = '{{%stats_utm_source}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::TABLE_NAME, [
            'id' => $this->primaryKey(11)->unsigned()->comment('ID'),
            'name' => $this->string(255)->notNull()->comment('Наименование'),
        ]);
        $this->createIndex('NAME-utm',self::TABLE_NAME, ['name'], true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('NAME-utm',self::TABLE_NAME);
        $this->dropTable(self::TABLE_NAME);
    }
}
