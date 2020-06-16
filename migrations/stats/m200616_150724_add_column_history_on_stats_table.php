<?php

use yii\db\Migration;

/**
 * Class m200616_150724_add_column_history_on_stats_table
 */
class m200616_150724_add_column_history_on_stats_table extends Migration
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
        $this->addColumn(
            self::TABLE_NAME,
            'history',
            $this->boolean(1)->unsigned()->defaultValue(false)->comment('Флаг истории')->after('ip')
        );
        $this->createIndex('STATS-history',self::TABLE_NAME, ['history']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('STATS-history',self::TABLE_NAME);
        $this->dropColumn(
            self::TABLE_NAME,
            'history'
        );
    }
}
