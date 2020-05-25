<?php

use yii\db\Migration;

/**
 * Class m200522_163720_create_index_stat
 */
class m200522_163720_create_index_stat extends Migration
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
        $db = Yii::$app->db;

        if (!$db->createCommand('SHOW INDEX FROM stats WHERE Key_name = "STAT_NEWS"')->queryOne()) {
            $this->createIndex('STAT_NEWS',self::TABLE_NAME, ['news']);
        }
        if (!$db->createCommand('SHOW INDEX FROM stats WHERE Key_name = "STAT_IP"')->queryOne()) {
            $this->createIndex('STAT_IP',self::TABLE_NAME, ['ip']);
        }
        if (!$db->createCommand('SHOW INDEX FROM stats WHERE Key_name = "STAT_UA"')->queryOne()) {
            $this->createIndex('STAT_UA',self::TABLE_NAME, ['ua']);
        }
        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        return true;
    }
}
