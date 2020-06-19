<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%stats_partners}}`.
 */
class m200618_200930_create_stats_partner_table extends Migration
{
    /**
     * @var string
     */
    const TABLE_NAME = '{{%stats_partner}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::TABLE_NAME, [
            'id' => $this->primaryKey(11)->unsigned()->comment('ID'),
            'name' => $this->string(255)->notNull()->comment('Наименование'),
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
