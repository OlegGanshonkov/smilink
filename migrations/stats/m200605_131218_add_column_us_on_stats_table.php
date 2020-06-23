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
            'utmSource',
            $this->integer(11)->unsigned()->comment('ID UTM Source')->after('userAgent')
        );
        $this->createIndex('STATS-utmSource',self::TABLE_NAME, ['utmSource']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::TABLE_NAME, 'utmSource');
    }
}
