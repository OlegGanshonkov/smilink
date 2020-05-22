<?php

use yii\db\Migration;
use \app\modules\panel\models\Stats;
use \app\modules\panel\models\StatsIP;

/**
 * Class m200522_072159_alter_stats_table
 */
class m200522_072159_alter_stats_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            Stats::tableName(),
            'ip',
            $this->integer(11)->unsigned()->comment('ID IP адреса')->after('ua')
        );
        $this->addForeignKey(
            'FK_STATS_IP_TO_IP_ID',
            Stats::tableName(), 'ip',
            StatsIP::tableName(), 'id',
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
            'FK_STATS_IP_TO_IP_ID',
            Stats::tableName()
        );
        $this->dropColumn(
            Stats::tableName(),
            'ip'
        );
    }
}
