<?php

use yii\db\Migration;

/**
 * Class m200618_201230_add_column_partner_on_stats_table
 */
class m200618_201230_add_column_partner_on_stats_table extends Migration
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
            'p',
            $this->integer(11)->unsigned()->comment('ID партнера')->after('t')
        );
        $this->createIndex('STATS-partner',self::TABLE_NAME, ['p']);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('STATS-partner',self::TABLE_NAME);
        $this->dropColumn(
            self::TABLE_NAME,
            'p'
        );
    }
}
