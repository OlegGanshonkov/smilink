<?php

use yii\db\Migration;

/**
 * Class m200709_100109_update_stats
 */
class m200709_100109_update_stats extends Migration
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
        $this->execute("UPDATE `stats` SET `dateYmd`=DATE_FORMAT(FROM_UNIXTIME(`created_at`), '%Y%m%d') WHERE 1");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200709_100109_update_stats cannot be reverted.\n";

        return false;
    }

}
