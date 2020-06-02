<?php

use yii\db\Migration;

/**
 * Class m200528_093715_create_table_stats_history_table_on_db2
 */
class m200528_093715_create_table_stats_history_table_on_db2 extends Migration
{
    /**
     * @var string
     */
    const TABLE_NAME = '{{%stats_history}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::TABLE_NAME, [
            'id' => $this->primaryKey(11)->unsigned()->comment('ID'),
            'item' => $this->integer(11)->unsigned()->comment('ID целевой записи'),
            'category' => $this->string(10)->notNull()->comment('Категория'),
            'c'  => $this->integer(10)->defaultValue(false)->comment('Кликов'),
            'v'  => $this->integer(10)->defaultValue(false)->comment('Просмотров'),
            'uc' => $this->integer(10)->defaultValue(false)->comment('Уникальных кликов'),
            'uv' => $this->integer(10)->defaultValue(false)->comment('Уникальных просмотров'),
            'created_at' => $this->integer()->unsigned()->comment('Дата создания (unix)'),
        ]);
        $this->createIndex('STATS_HISTORY-item',self::TABLE_NAME, ['item']);
        $this->createIndex('STATS_HISTORY-category',self::TABLE_NAME, ['category']);
        $this->createIndex('STATS_HISTORY-uv',self::TABLE_NAME, ['uv']);
        $this->createIndex('STATS_HISTORY-uc',self::TABLE_NAME, ['uc']);
        $this->createIndex('STATS_HISTORY-v',self::TABLE_NAME, ['v']);
        $this->createIndex('STATS_HISTORY-c',self::TABLE_NAME, ['c']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('STATS_HISTORY-category',self::TABLE_NAME);
        $this->dropIndex('STATS_HISTORY-item',self::TABLE_NAME);
        $this->dropIndex('STATS_HISTORY-uv',self::TABLE_NAME);
        $this->dropIndex('STATS_HISTORY-uc',self::TABLE_NAME);
        $this->dropIndex('STATS_HISTORY-v',self::TABLE_NAME);
        $this->dropIndex('STATS_HISTORY-c',self::TABLE_NAME);
        $this->dropTable(self::TABLE_NAME);
    }
}
