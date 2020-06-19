<?php

use yii\db\Migration;

/**
 * Class m200619_130623_alter_column_ua_on_stats_ua_table
 */
class m200619_130623_alter_column_ua_on_stats_ua_table extends Migration
{
    /**
     * @var string
     */
    const TABLE_NAME = '{{%stats_user_agent}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn(self::TABLE_NAME,
            'ua',
            $this->text()->notNull()->comment('UserAgent')
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn(self::TABLE_NAME,
            'ua',
            $this->string(255)->notNull()->comment('UserAgent')
        );
    }
}
