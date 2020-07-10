<?php

use yii\db\Migration;

/**
 * Class m200709_094536_change_stats
 */
class m200709_094536_change_stats extends Migration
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
        $this->addColumn(self::TABLE_NAME, 'dateYmd', $this->integer(11)
            ->notNull()->defaultValue(0)->comment('дата Ymd'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::TABLE_NAME, 'dateYmd');
    }
}
