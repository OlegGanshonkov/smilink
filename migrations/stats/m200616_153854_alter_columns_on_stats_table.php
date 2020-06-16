<?php

use yii\db\Migration;

/**
 * Class m200616_153854_alter_columns_on_stats_table
 */
class m200616_153854_alter_columns_on_stats_table extends Migration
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
        $this->alterColumn(self::TABLE_NAME,
            'c',
            $this->integer(5)->defaultValue(false)->comment('Клики')
        );
        $this->alterColumn(self::TABLE_NAME,
            'v',
            $this->integer(5)->defaultValue(false)->comment('Просмотры')
        );
        $this->alterColumn(self::TABLE_NAME,
            'uc',
            $this->integer(5)->defaultValue(false)->comment('Уникальные клики')
        );
        $this->alterColumn(self::TABLE_NAME,
            'uv',
            $this->integer(5)->defaultValue(false)->comment('Уникальные просмотры')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return true;
    }
}
