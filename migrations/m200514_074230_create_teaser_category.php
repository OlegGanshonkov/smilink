<?php

use yii\db\Migration;

/**
 * Class m200514_074230_create_teaser_category
 */
class m200514_074230_create_teaser_category extends Migration
{
    /**
     * @var string
     */
    const TABLE_NAME = '{{%teaser_category}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::TABLE_NAME, [
            'id' => $this->primaryKey(11)->unsigned()->comment('ID'),
            'name' => $this->string(120)->notNull()->comment('Наименование'),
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
