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
            'target',
            $this->integer(11)->unsigned()->comment('ID Target')->after('utmSource')
        );
        $this->createIndex('STATS-target',self::TABLE_NAME, ['target']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::TABLE_NAME, 'target');
    }
}
