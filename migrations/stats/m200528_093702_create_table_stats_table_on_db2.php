<?php

use yii\db\Migration;

/**
 * Class m200528_093702_create_table_stats_table_on_db2
 */
class m200528_093702_create_table_stats_table_on_db2 extends Migration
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
        $this->createTable(self::TABLE_NAME, [
            'id' => $this->primaryKey(11)->unsigned()->comment('ID'),
            'item' => $this->integer(11)->unsigned()->comment('ID целевой записи'),
            'category' => $this->string(10)->notNull()->comment('Категория'),
            'c'  => $this->boolean(1)->defaultValue(false)->comment('Клик'),
            'v'  => $this->boolean(1)->defaultValue(false)->comment('Просмотр'),
            'uc' => $this->boolean(1)->defaultValue(false)->comment('Уникальный клик'),
            'uv' => $this->boolean(1)->defaultValue(false)->comment('Уникальный просмотр'),
            'ua' => $this->integer(11)->unsigned()->comment('ID User Agent'),
            'ip' => $this->integer(11)->unsigned()->comment('ID IP'),
            'created_at' => $this->integer()->unsigned()->comment('Дата создания (unix)'),
        ]);
        $this->createIndex('STATS-category',self::TABLE_NAME, ['category']);
        $this->createIndex('STATS-item',self::TABLE_NAME, ['item']);
        $this->createIndex('STATS-ip',self::TABLE_NAME, ['ip']);
        $this->createIndex('STATS-ua',self::TABLE_NAME, ['ua']);
        $this->createIndex('STATS-uv',self::TABLE_NAME, ['uv']);
        $this->createIndex('STATS-uc',self::TABLE_NAME, ['uc']);
        $this->createIndex('STATS-v',self::TABLE_NAME, ['v']);
        $this->createIndex('STATS-c',self::TABLE_NAME, ['c']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('STATS-category',self::TABLE_NAME);
        $this->dropIndex('STATS-item',self::TABLE_NAME);
        $this->dropIndex('STATS-ip',self::TABLE_NAME);
        $this->dropIndex('STATS-ua',self::TABLE_NAME);
        $this->dropIndex('STATS-uv',self::TABLE_NAME);
        $this->dropIndex('STATS-uc',self::TABLE_NAME);
        $this->dropIndex('STATS-v',self::TABLE_NAME);
        $this->dropIndex('STATS-c',self::TABLE_NAME);
        $this->dropTable(self::TABLE_NAME);
    }
}
