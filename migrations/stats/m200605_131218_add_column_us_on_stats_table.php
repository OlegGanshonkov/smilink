<?php

use yii\db\Migration;

/**
 * Class m200605_131218_add_column_us_on_stats_table
 */
class m200605_131218_add_column_us_on_stats_table extends Migration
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
            'us',
            $this->integer(11)->unsigned()->comment('ID UTM Source')->after('ua')
        );
        $this->createIndex('STATS-us',self::TABLE_NAME, ['us']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('STATS-us',self::TABLE_NAME);
        $this->dropColumn(
            self::TABLE_NAME,
            'us'
        );
    }
}
