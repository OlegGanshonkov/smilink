<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%stats}}`.
 */
class m200520_065444_create_stats_table extends Migration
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
            'views' => $this->integer()->comment('Просмотры'),
            'u_views' => $this->integer()->comment('Уникальные просмотры'),
            'clicks' => $this->integer()->comment('Клики'),
            'u_clicks' => $this->integer()->comment('Уникальные клики'),
            'ctr' => $this->float()->comment('CTR'),
            'news' => $this->integer(11)->unsigned()->comment('ID новости'),
            'ua' => $this->integer(11)->unsigned()->comment('ID User Agent'),
            'created_at' => $this->integer()->unsigned()->comment('Дата создания (unix)'),
            'updated_at' => $this->integer()->unsigned()->comment('Дата обновления (unix)'),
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
