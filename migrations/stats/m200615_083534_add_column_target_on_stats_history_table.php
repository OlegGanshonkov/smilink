<?php

use yii\db\Migration;

/**
 * Class m200615_083534_add_column_target_on_stats_history_table
 */
class m200615_083534_add_column_target_on_stats_history_table extends Migration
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
        $this->addColumn(
            self::TABLE_NAME,
            't',
            $this->integer(11)->unsigned()->comment('ID Target')->after('us')
        );
        $this->createIndex('STATS-HISTORY-t',self::TABLE_NAME, ['t']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('STATS-HISTORY-t',self::TABLE_NAME);
        $this->dropColumn(
            self::TABLE_NAME,
            't'
        );
    }
}
