<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%news_company}}`.
 */
class m200518_141554_create_news_company_table extends Migration
{
    /**
     * @var string
     */
    const TABLE_NAME = '{{%news_company}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::TABLE_NAME, [
            'id' => $this->primaryKey(11)->unsigned()->comment('ID'),
            'name' => $this->string(120)->notNull()->comment('Наименование'),
            'status' => $this->integer()->unsigned()->notNull()->comment('Статус'),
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
