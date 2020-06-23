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
            'click' => $this->integer(5)->defaultValue(false)->comment('Клик'),
            'view' => $this->integer(5)->defaultValue(false)->comment('Просмотр'),
            'uniqueClick' => $this->integer(5)->defaultValue(false)->comment('Уникальный клик'),
            'uniqueView' => $this->integer(5)->defaultValue(false)->comment('Уникальный просмотр'),
            'userAgent' => $this->integer(11)->unsigned()->comment('ID User Agent'),
            'ip' => $this->integer(11)->unsigned()->comment('ID IP'),
            'created_at' => $this->integer()->unsigned()->comment('Дата создания (unix)'),
        ]);
        $this->createIndex('STATS-category',self::TABLE_NAME, ['category']);
        $this->createIndex('STATS-item',self::TABLE_NAME, ['item']);
        $this->createIndex('STATS-ip',self::TABLE_NAME, ['ip']);
        $this->createIndex('STATS-userAgent',self::TABLE_NAME, ['userAgent']);
        $this->createIndex('STATS-uniqueView',self::TABLE_NAME, ['uniqueView']);
        $this->createIndex('STATS-uniqueClick',self::TABLE_NAME, ['uniqueClick']);
        $this->createIndex('STATS-view',self::TABLE_NAME, ['view']);
        $this->createIndex('STATS-click',self::TABLE_NAME, ['click']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable(self::TABLE_NAME);
    }
}
