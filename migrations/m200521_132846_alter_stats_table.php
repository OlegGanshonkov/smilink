<?php

use yii\db\Migration;
use \app\modules\panel\models\StatsUserAgent;
use app\modules\panel\models\News;

/**
 * Class m200521_132846_alter_stats_table
 */
class m200521_132846_alter_stats_table extends Migration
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
        $this->addForeignKey(
            'FK_UA_TO_STAT_USER_AGENT_ID',
            self::TABLE_NAME, 'ua',
            StatsUserAgent::tableName(), 'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'FK_STATS_NEWS_TO_NEWS_ID',
            self::TABLE_NAME, 'news',
            News::tableName(), 'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(
            'FK_UA_TO_STAT_USER_AGENT_ID',
            self::TABLE_NAME
        );
        $this->dropForeignKey(
            'FK_STATS_NEWS_TO_NEWS_ID',
            self::TABLE_NAME
        );
    }
}
