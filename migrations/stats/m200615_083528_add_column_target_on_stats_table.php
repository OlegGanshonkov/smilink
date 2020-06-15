<?php

use yii\db\Migration;

/**
 * Class m200615_083528_add_column_target_on_stats_table
 */
class m200615_083528_add_column_target_on_stats_table extends Migration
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
            't',
            $this->integer(11)->unsigned()->comment('ID Target')->after('us')
        );
        $this->createIndex('STATS-t',self::TABLE_NAME, ['t']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('STATS-t',self::TABLE_NAME);
        $this->dropColumn(
            self::TABLE_NAME,
            't'
        );
    }
}
