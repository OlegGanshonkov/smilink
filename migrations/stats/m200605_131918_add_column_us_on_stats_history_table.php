<?php

use yii\db\Migration;

/**
 * Class m200605_131918_add_column_us_on_stats_history_table
 */
class m200605_131918_add_column_us_on_stats_history_table extends Migration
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
            'us',
            $this->integer(11)->unsigned()->comment('ID UTM Source')->after('uv')
        );
        $this->createIndex('STATS-HISTORY-us',self::TABLE_NAME, ['us']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('STATS-HISTORY-us',self::TABLE_NAME);
        $this->dropColumn(
            self::TABLE_NAME,
            'us'
        );
    }
}
